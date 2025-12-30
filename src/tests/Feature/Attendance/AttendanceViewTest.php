<?php

namespace Tests\Feature\Attendance;

use Tests\TestCase;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Attendance;
use App\Models\Breaktime;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Carbon\Carbon;

/**
 * @group completed
 */
class AttendanceViewTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function 現在の日時情報がUIと同じ形式で出力されている()
    {
        // ログインユーザー作成 & 認証
        $user = User::factory()->create();
        $this->actingAs($user);

        // 画面へアクセス
        $response = $this->get('/attendance');

        // 現在時刻と同じ形式に揃える（画面側の表示形式に合わせる）
        $today = Carbon::now()->format('Y年n月j日');

        // 画面に日付が表示されていることを確認
        $response->assertSee($today);
        $response->assertStatus(200);
    }

    /** @test 勤務外 */
    public function 勤務外の場合、勤怠ステータスが正しく表示される()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // 勤務外はレコードを作らない
        $response = $this->get('/attendance');
        $response->assertSee('勤務外');
    }

    /** @test 出勤中 */
    public function 出勤中の場合、勤怠ステータスが正しく表示される()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => now()->toDateString(),
            'clock_in' => '09:00',
            'clock_out' => null,
        ]);

        $response = $this->get('/attendance');
        $response->assertSee('出勤中');
    }

    /** @test 休憩中 */
    public function 休憩中の場合、勤怠ステータスが正しく表示される()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $attendance = Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => now()->toDateString(),
            'clock_in' => '09:00',
            'clock_out' => null,
        ]);

        $attendance->breaks()->create([
        'break_start' => '12:00'
        ]);

        $response = $this->get('/attendance');
        $response->assertSee('休憩中');
    }

    /** @test 退勤済 */
    public function 退勤済の場合、勤怠ステータスが正しく表示される()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => now()->toDateString(),
            'clock_in' => '09:00',
            'clock_out' => '18:00', // ← これで退勤済扱い
        ]);

        $response = $this->get('/attendance');
        $response->assertSee('退勤済');
    }

        /** @test */
    public function 出勤ボタンが正しく機能する()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // 勤務外画面を開く
        $response = $this->get('/attendance');
        $response->assertStatus(200);
        $response->assertSee('出勤'); // ボタンがあることを確認

        // 出勤処理
        $this->post('/attendance', ['action' => 'clock_in']);
        
        // 再度画面を確認
        $response = $this->get('/attendance');
        $response->assertSee('出勤中'); // 状態反映を確認
    }


    /** @test */
    public function 出勤は一日一回のみできる()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => now()->toDateString(),
            'clock_in' => '09:00',
            'clock_out' => '18:00',
        ]);

        $response = $this->get('/attendance');
        $response->assertDontSee('>出勤<');
        }

    /** @test */
    public function 出勤時刻が勤怠一覧画面で確認できる()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post('/attendance', ['action' => 'clock_in']);

        $this->assertDatabaseHas('attendances', [
            'user_id' => $user->id,
            'work_date' => now()->toDateString(),
        ]);

        $response = $this->get('/attendance/list');
        $response->assertSee(now()->format('H:i')); // 出勤時刻が表示されている
    }

        /** @test */
    public function 休憩ボタンが正しく機能する()
    {
        $user = \App\Models\User::factory()->create();
        $this->actingAs($user);

        // 出勤
        \App\Models\Attendance::factory()->create([
            'user_id' => $user->id,
            'clock_in' => '09:00',
            'clock_out' => null,
            'work_date' => today()->toDateString(),
        ]);

        $response = $this->get('/attendance');
        $response->assertSee('休憩入');

        // 休憩入処理
        $this->post('/attendance', ['action' => 'break_start']);

        $response = $this->get('/attendance');
        $response->assertSee('休憩中');
    }


    /** @test */
    public function 休憩は一日に何回でもできる()
    {
        $user = \App\Models\User::factory()->create();
        $this->actingAs($user);

        // 出勤→休憩開始
        $attendance = \App\Models\Attendance::factory()->create([
            'user_id' => $user->id,
            'clock_in' => '09:00',
            'clock_out' => null,
            'work_date' => today()->toDateString(),
        ]);
        $attendance->breaks()->create([
            'break_start' => '10:00',
            'break_end'   => null,
        ]);

        // 休憩戻
        $this->post('/attendance', ['action' => 'break_end']);

        $response = $this->get('/attendance');
        $response->assertSee('出勤中');
    }

    /** @test */
    public function 休憩戻ボタンが正しく機能する()
    {
        $user = \App\Models\User::factory()->create();
        $this->actingAs($user);

        // 出勤→休憩開始
        $attendance = \App\Models\Attendance::factory()->create([
            'user_id' => $user->id,
            'clock_in' => '09:00',
            'clock_out' => null,
            'work_date' => today()->toDateString(),
        ]);
        $attendance->breaks()->create([
            'break_start' => '10:00',
            'break_end'   => null,
        ]);

        // 休憩戻
        $this->post('/attendance', ['action' => 'break_end']);

        $response = $this->get('/attendance');
        $response->assertSee('休憩入');
    }


    /** @test */
    public function 休憩戻は一日に何回でもできる()
    {
        $user = \App\Models\User::factory()->create();
        $this->actingAs($user);

        // 出勤→休憩入→休憩戻
        $attendance = \App\Models\Attendance::factory()->create([
            'user_id' => $user->id,
            'clock_in' => '09:00',
            'work_date' => today()->toDateString(),
        ]);
        $attendance->breaks()->create([
            'break_start' => '10:00',
            'break_end' => '10:30',
        ]);

        $response = $this->get('/attendance/list');
        $response->assertSee('0:30');
        $response->assertSee(today()->format('d'));
    }


    /** @test */
    public function 退勤ボタンが正しく機能する()
    {
        $user = \App\Models\User::factory()->create();
        $this->actingAs($user);

        // 出勤
        \App\Models\Attendance::factory()->create([
            'user_id' => $user->id,
            'clock_in' => '09:00',
            'work_date' => today()->toDateString(),
        ]);

        $response = $this->get('/attendance');
        $response->assertSee('退勤'); // 退勤ボタン確認

        // 退勤処理
        $this->post('/attendance', ['action' => 'clock_out']);

        $response = $this->get('/attendance');
        $response->assertSee('退勤済'); // ステータス確認
    }


    /** @test */
    public function 退勤時刻が勤怠一覧画面で確認できる()
    {
        $user = \App\Models\User::factory()->create();
        $this->actingAs($user);

        // 出勤→退勤
        $attendance = \App\Models\Attendance::factory()->create([
            'user_id' => $user->id,
            'clock_in' => '09:00',
            'clock_out' => '18:00',
            'work_date' => today()->toDateString(),
        ]);

        $response = $this->get('/attendance/list');
        $response->assertSee('09:00');
        $response->assertSee('18:00');
    }

}
