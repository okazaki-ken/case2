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
class AdminAttendanceListTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function その日になされた全ユーザーの勤怠情報が正確に確認できる()
    {
        // 管理者ユーザー
        $admin = User::create([
            'name' => '管理者',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);

        // 一般ユーザー2名
        $userA = User::create([
            'name' => '山田太郎',
            'email' => 'a@test.com',
            'password'=>bcrypt('pass')
        ]);

        $userB = User::create([
            'name' => '佐藤花子',
            'email' => 'b@test.com',
            'password'=>bcrypt('pass')
        ]);

        // 出勤データ（モック）
        $attendanceA = Attendance::create([
            'user_id'   => $userA->id,
            'work_date' => today()->toDateString(),
            'clock_in'  => '09:00',
            'clock_out' => '18:00',
        ]);

        $attendanceB = Attendance::create([
            'user_id'   => $userB->id,
            'work_date' => today()->toDateString(),
            'clock_in'  => '10:00',
            'clock_out' => '19:00',
        ]);

        // 休憩データ登録（自動計算が動くポイント）
        \App\Models\BreakTime::create([
            'attendance_id' => $attendanceA->id,
            'break_start'   => '12:00',
            'break_end'     => '13:00', // → 01:00
        ]);

        \App\Models\BreakTime::create([
            'attendance_id' => $attendanceB->id,
            'break_start'   => '15:00',
            'break_end'     => '15:30', // → 00:30
        ]);

        // 管理者ログイン
        $this->actingAs($admin);

        // 管理者勤怠一覧へ
        $response = $this->get('/admin/attendance/list');

        // 表示確認
        $response->assertStatus(200);
        $response->assertSee('山田太郎');
        $response->assertSee('佐藤花子');
        $response->assertSee('9:00');
        $response->assertSee('19:00');
        $response->assertSee('1:00'); // 休憩
        $response->assertSee('0:30'); // 休憩
        $response->assertSee('8:00'); // 9h - 1h
        $response->assertSee('8:30'); // 9h - 0.5h
    }

    /** @test */
    public function 遷移した際に現在の日付が表示される()
    {
        $admin = User::create([
            'name' => '管理者','email' => 'admin2@test.com','password'=>bcrypt('password'),'is_admin'=>true
        ]);

        $this->actingAs($admin);

        $response = $this->get('/admin/attendance/list');

        $response->assertStatus(200);
        $response->assertSee(Carbon::now()->format('Y/m/d'));
    }

    /** @test */
    public function 「前日」を押下した時に前の日の勤怠情報が表示される()
    {
        $admin = User::create(['name' => '管理者','email'=>'admin3@test.com','password'=>bcrypt('password'),'is_admin'=>true]);

        $this->actingAs($admin);

        $yesterday = Carbon::now()->subDay()->format('Y-m-d');
        $response = $this->get('/admin/attendance/list?day='.$yesterday);

        $response->assertStatus(200);
        $response->assertSee(Carbon::now()->subDay()->format('Y/m/d'));
    }

    /** @test */
    public function 「翌日」を押下した時に次の日の勤怠情報が表示される()
    {
        $admin = User::create(['name' => '管理者','email'=>'admin4@test.com','password'=>bcrypt('password'),'is_admin'=>true]);

        $this->actingAs($admin);

        $tomorrow = Carbon::now()->addDay()->format('Y-m-d');
        $response = $this->get('/admin/attendance/list?day='.$tomorrow);

        $response->assertStatus(200);
        $response->assertSee(Carbon::now()->addDay()->format('Y/m/d'));
    }

}
