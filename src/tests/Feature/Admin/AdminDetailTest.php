<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Attendance;
use App\Models\BreakTime;
use Carbon\Carbon;

/**
 * @group completed
 */
class AdminAttendanceDetailTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function 勤怠詳細画面に表示されるデータが選択したものになっている()
    {
        $admin = User::create([
            'name' => '管理者',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);

        $attendance = Attendance::create([
            'user_id' => $admin->id,
            'work_date' => '2025-01-10',
            'clock_in' => '09:00',
            'clock_out' => '18:00',
        ]);

        $this->actingAs($admin);

        $response = $this->get(route('admin.detail', $attendance->id));

        $response->assertStatus(200);
        $response->assertSee('09:00');
        $response->assertSee('18:00');
        $response->assertSee('2025年'); // 和暦表示確認
        $response->assertSee('1月10日');
    }

    /** @test */
    public function 出勤時間が退勤時間より後になっている場合、エラーメッセージが表示される()
    {
        $admin = User::create([
            'name' => '管理者', 'email' => 'admin2@test.com',
            'password' => bcrypt('password'), 'is_admin' => true,
        ]);

        $attendance = Attendance::create([
            'user_id' => $admin->id,
            'work_date' => today(),
            'clock_in' => '09:00',
            'clock_out' => '18:00',
        ]);

        $this->actingAs($admin);

        $response = $this
            ->from(route('admin.detail', $attendance->id))
            ->put(route('attendance.update', $attendance->id), [
                'clock_in' => '20:00',
                'clock_out' => '18:00',
                'remarks' => 'test',
            ]);

        $response->assertRedirect(route('admin.detail', $attendance->id));
        $response->assertSessionHasErrors(['clock_out' => '出勤時間もしくは退勤時間が不適切な値です']);
    }

    /** @test */
    public function 休憩開始時間が退勤時間より後になっている場合、エラーメッセージが表示される()
    {
        $admin = User::create([
            'name'=>'管理者','email'=>'admin3@test.com',
            'password'=>bcrypt('password'),'is_admin'=>true,
        ]);

        $attendance = Attendance::create([
            'user_id'=>$admin->id,'work_date'=>today(),
            'clock_in'=>'09:00','clock_out'=>'18:00',
        ]);

        $this->actingAs($admin);

        $response = $this
            ->from(route('admin.detail', $attendance->id))
            ->put(route('attendance.update', $attendance->id), [
                'clock_in' => '09:00',
                'clock_out' => '18:00',
                'remarks' => 'test',
                'breaks' => [
                    ['break_start' => '19:00', 'break_end' => '19:30'],
                ]
            ]);

        $response->assertRedirect(route('admin.detail', $attendance->id));
        $response->assertSessionHasErrors(['breaks.0.break_start' => '休憩時間が不適切な値です']);
    }

    /** @test */
    public function 休憩終了時間が退勤時間より後になっている場合、エラーメッセージが表示される()
    {
        $admin = User::create([
            'name'=>'管理者','email'=>'admin4@test.com',
            'password'=>bcrypt('password'),'is_admin'=>true,
        ]);

        $attendance = Attendance::create([
            'user_id'=>$admin->id,'work_date'=>today(),
            'clock_in'=>'09:00','clock_out'=>'18:00',
        ]);

        $this->actingAs($admin);

        $response = $this
            ->from(route('admin.detail', $attendance->id))
            ->put(route('attendance.update', $attendance->id), [
                'clock_in'=>'09:00', 'clock_out'=>'18:00','remarks'=>'test',
                'breaks'=>[
                    ['break_start'=>'15:00','break_end'=>'19:00']
                ],
            ]);

        $response->assertRedirect(route('admin.detail', $attendance->id));
        $response->assertSessionHasErrors(['breaks.0.break_end' => '休憩時間もしくは退勤時間が不適切な値です']);
    }

    /** @test */
    public function 備考欄が未入力の場合のエラーメッセージが表示される()
    {
        $admin = User::create([
            'name'=>'管理者','email'=>'admin5@test.com',
            'password'=>bcrypt('password'),'is_admin'=>true,
        ]);

        $attendance = Attendance::create([
            'user_id'=>$admin->id,'work_date'=>today(),
            'clock_in'=>'09:00','clock_out'=>'18:00',
        ]);

        $this->actingAs($admin);

        $response = $this
            ->from(route('admin.detail', $attendance->id))
            ->put(route('attendance.update', $attendance->id), [
                'clock_in'=>'09:00','clock_out'=>'18:00','remarks'=>''
            ]);

        $response->assertRedirect(route('admin.detail', $attendance->id));
        $response->assertSessionHasErrors(['remarks' => '備考を記入してください']);
    }
}
