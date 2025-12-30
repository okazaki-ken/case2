<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;

/**
 * @group completed
 */
class AdminStaffAttendanceTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function 管理者ユーザーが全一般ユーザーの「氏名」「メールアドレス」を確認できる()
    {
        $admin = User::create([
            'name'=>'管理者','email'=>'admin@test.com',
            'password'=>bcrypt('pass'),'is_admin'=>true,
        ]);

        $userA = User::create(['name'=>'山田太郎','email'=>'yamada@test.com','password'=>bcrypt('pass')]);
        $userB = User::create(['name'=>'佐藤花子','email'=>'sato@test.com','password'=>bcrypt('pass')]);

        $this->actingAs($admin);
        $response = $this->get(route('admin.staff'));

        $response->assertStatus(200);
        $response->assertSee('山田太郎');
        $response->assertSee('yamada@test.com');
        $response->assertSee('佐藤花子');
        $response->assertSee('sato@test.com');
    }

        /** @test */
    public function ユーザーの勤怠情報が正しく表示される()
    {
        $admin = User::create([
            'name'=>'管理者','email'=>'admin2@test.com',
            'password'=>bcrypt('pass'),'is_admin'=>true,
        ]);

        $user = User::create([
            'name'=>'山田太郎','email'=>'user@test.com','password'=>bcrypt('pass')
        ]);

        Attendance::create([
            'user_id' => $user->id,
            'work_date' => '2025-12-10',
            'clock_in' => '09:00',
            'clock_out'=> '18:00'
        ]);

        $this->actingAs($admin);

        $response = $this->get("/admin/attendance/staff/{$user->id}");
        $response->assertStatus(200);
        $response->assertSee('山田太郎');
        $response->assertSee('12/10');
        $response->assertSee('09:00');
        $response->assertSee('18:00');
    }


    /** @test */
    public function 「前月」を押下した時に表示月の前月の情報が表示される()
    {
        $admin = User::create(['name'=>'管理者','email'=>'admin3@test.com','password'=>bcrypt('pass'),'is_admin'=>true]);
        $user = User::create(['name'=>'一般','email'=>'user3@test.com','password'=>bcrypt('pass')]);

        Attendance::create([
            'user_id'=>$user->id,'work_date'=>Carbon::parse('2025-01-10'),
            'clock_in'=>'09:00','clock_out'=>'18:00'
        ]);

        $this->actingAs($admin);

        $response = $this->get(route('admin.monthly', [
            'id'=>$user->id,
            'month'=>'2024-12' // ← 前月へ移動
        ]));

        $response->assertStatus(200);
        $response->assertSee('2024-12'); // 対象月表示
    }

    /** @test */
    public function 「翌月」を押下した時に表示月の前月の情報が表示される()
    {
        $admin = User::create(['name'=>'管理者','email'=>'admin4@test.com','password'=>bcrypt('pass'),'is_admin'=>true]);
        $user = User::create(['name'=>'一般','email'=>'user4@test.com','password'=>bcrypt('pass')]);

        Attendance::create([
            'user_id'=>$user->id,'work_date'=>Carbon::parse('2025-02-05'),
            'clock_in'=>'08:00','clock_out'=>'17:00'
        ]);

        $this->actingAs($admin);

        $response = $this->get(route('admin.monthly', [
            'id'=>$user->id,
            'month'=>'2025-03' // ← 翌月へ移動
        ]));

        $response->assertStatus(200);
        $response->assertSee('2025-03');
    }

    /** @test */
    public function 「詳細」を押下すると、その日の勤怠詳細画面に遷移する()
    {
        $admin = User::create(['name'=>'管理者','email'=>'admin5@test.com','password'=>bcrypt('pass'),'is_admin'=>true]);
        $user = User::create(['name'=>'一般','email'=>'user5@test.com','password'=>bcrypt('pass')]);

        $attendance = Attendance::create([
            'user_id'=>$user->id,'work_date'=>today(),
            'clock_in'=>'09:00','clock_out'=>'18:00'
        ]);

        $this->actingAs($admin);
        $response = $this->get(route('admin.detail', $attendance->id));

        $response->assertStatus(200);
        $response->assertSee('勤怠詳細');      // タイトル表示
        $response->assertSee('09:00');         // データ確認
        $response->assertSee('18:00');
    }
}
