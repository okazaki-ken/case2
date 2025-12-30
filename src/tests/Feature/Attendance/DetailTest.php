<?php

namespace Tests\Feature\Attendance;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;

/**
 * @group completed
 */
class DetailTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function 勤怠詳細画面の「名前」がログインユーザーの氏名になっている()
    {
        $user = User::factory()->create(['name' => 'テスト太郎']);
        $attendance = Attendance::factory()->create([
            'user_id'   => $user->id,
            'work_date' => '2025-01-10',
            'clock_in'  => '09:00',
            'clock_out' => '18:00',
        ]);

        $this->actingAs($user);

        $response = $this->get("/attendance/detail/{$attendance->id}");
        $response->assertStatus(200);
        $response->assertSee('テスト太郎'); // 名前の表示確認
    }

    /** @test */
    public function 勤怠詳細画面の「日付」が選択した日付になっている()
    {
        $user = User::factory()->create();
        $attendance = Attendance::factory()->create([
            'user_id'   => $user->id,
            'work_date' => '2025-02-01',
        ]);

        $this->actingAs($user);

        $response = $this->get("/attendance/detail/{$attendance->id}");
        // ビュー側のフォーマットに合わせて確認
        $response->assertSee('2025年');
        $response->assertSee('2月1日');
    }

    /** @test */
    public function 「出勤・退勤」にて記されている時間がログインユーザーの打刻と一致している()
    {
        $user = User::factory()->create();
        $attendance = Attendance::factory()->create([
            'user_id'   => $user->id,
            'work_date' => today()->toDateString(),
            'clock_in'  => '08:30',
            'clock_out' => '17:30',
        ]);

        $this->actingAs($user);

        $response = $this->get("/attendance/detail/{$attendance->id}");
        $response->assertSee('08:30');
        $response->assertSee('17:30');
    }

    /** @test */
    public function 「休憩」にて記されている時間がログインユーザーの打刻と一致している()
    {
        $user = User::factory()->create();
        $attendance = Attendance::factory()->create([
            'user_id'   => $user->id,
            'work_date' => today()->toDateString(),
            'clock_in'  => '08:30',
            'clock_out' => '17:30',
        ]);

        $attendance->breaks()->create([
            'break_start' => '12:00',
            'break_end'   => '13:00',
        ]);

        $this->actingAs($user);

        $response = $this->get("/attendance/detail/{$attendance->id}");
        $response->assertSee('12:00');
        $response->assertSee('13:00');
    }

    /** @test */
    public function 出勤時間が退勤時間より後になっている場合、エラーメッセージが表示される()
    {
        $user = User::factory()->create();
        $attendance = Attendance::factory()->create([
            'user_id'   => $user->id,
            'work_date' => today()->toDateString(),
            'clock_in'  => '09:00',
            'clock_out' => '18:00',
        ]);

        $this->actingAs($user);

        $response = $this
            ->from("/attendance/detail/{$attendance->id}")
            ->put("/attendance/detail/{$attendance->id}", [
                'work_date' => today()->toDateString(),
                'clock_in'  => '20:00', // 退勤より後
                'clock_out' => '18:00',
                'remarks'   => 'test',
            ]);
        
        $response->assertRedirect("/attendance/detail/{$attendance->id}");
        $response->assertSessionHasErrors(['clock_out' => '出勤時間もしくは退勤時間が不適切な値です']);
    }

    /** @test */
    public function 休憩開始時間が退勤時間より後になっている場合、エラーメッセージが表示される()
    {
        $user = User::factory()->create();
        $attendance = Attendance::factory()->create([
            'user_id'   => $user->id,
            'work_date' => today()->toDateString(),
            'clock_in'  => '09:00',
            'clock_out' => '18:00',
        ]);

        $this->actingAs($user);

        $response = $this
            ->from("/attendance/detail/{$attendance->id}")
            ->put("/attendance/detail/{$attendance->id}", [
                'clock_in'     => '09:00',
                'clock_out'    => '18:00',
                'remarks'      => 'test',
                'breaks' => [
                    ['break_start' => '19:00', 'break_end' => '19:30'], // 退勤後
                ],
            ]);

        $response->assertRedirect("/attendance/detail/{$attendance->id}");
        $response->assertSessionHasErrors(['breaks.0.break_start' => '休憩時間が不適切な値です',]);
    }

    /** @test */
    public function 休憩終了時間が退勤時間より後になっている場合、エラーメッセージが表示される()
    {
        $user = User::factory()->create();
        $attendance = Attendance::factory()->create([
            'user_id'   => $user->id,
            'work_date' => today()->toDateString(),
            'clock_in'  => '09:00',
            'clock_out' => '18:00',
        ]);

        $this->actingAs($user);

        $response = $this
            ->from("/attendance/detail/{$attendance->id}")
            ->put("/attendance/detail/{$attendance->id}", [
                'clock_in'     => '09:00',
                'clock_out'    => '18:00',                
                'remarks'      => 'test',
                'breaks' => [
                    ['break_start' => '17:00', 'break_end' => '19:00'], // 退勤後
                ],
                
            ]);

        $response->assertRedirect("/attendance/detail/{$attendance->id}");
        $response->assertSessionHasErrors(['breaks.0.break_end' => '休憩時間もしくは退勤時間が不適切な値です',]);
    }

    /** @test */
    public function 備考欄が未入力の場合のエラーメッセージが表示される()
    {
        $user = User::factory()->create();
        $attendance = Attendance::factory()->create([
            'user_id'   => $user->id,
            'work_date' => today()->toDateString(),
            'clock_in'  => '09:00',
            'clock_out' => '18:00',
        ]);

        $this->actingAs($user);

        $response = $this
            ->from("/attendance/detail/{$attendance->id}")
            ->put("/attendance/detail/{$attendance->id}", [
                'work_date' => today()->toDateString(),
                'clock_in'  => '09:00',
                'clock_out' => '18:00',
                'remarks'   => '', // 未入力
            ]);

        $response->assertRedirect("/attendance/detail/{$attendance->id}");       
        $response->assertSessionHasErrors(['remarks']);
        $response->assertSessionHasErrors(['remarks' => '備考を記入してください',]);
    }

    /** @test */
    public function 修正申請処理が実行される()
    {
        // ユーザーと管理者を作成
        $user = \App\Models\User::create([
            'name' => '一般ユーザー',
            'email' => 'user@test.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
        ]);

        $admin = \App\Models\User::create([
            'name' => '管理者',
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);

        // 勤怠データ作成
        $attendance = \App\Models\Attendance::create([
            'user_id' => $user->id,
            'work_date' => today()->toDateString(),
            'clock_in' => '09:00',
            'clock_out' => '18:00',
        ]);

        // 修正申請（＝更新処理の実行）
        $this->actingAs($user)->put("/attendance/detail/{$attendance->id}", [
            'clock_in'  => '10:00',
            'clock_out' => '19:00',
            'remarks'   => '修正依頼テスト',
        ]);

        // DBに申請データが保存されている確認
        $this->assertDatabaseHas('correction_requests', [
            'attendance_id' => $attendance->id,
            'remarks' => '修正依頼テスト',
            'status' => 'pending',
        ]);

        // 管理者で一覧画面確認
        $this->actingAs($admin);
        $response = $this->get('/stamp_correction_request/list');
        $response->assertStatus(200);
        $response->assertSee('修正依頼テスト');
    }

    /** @test */
    public function 「承認待ち」にログインユーザーが行った申請が全て表示されていること()
    {
        $user = \App\Models\User::create([
            'name' => '一般ユーザー',
            'email' => 'user2@test.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
        ]);

        $attendance = \App\Models\Attendance::create([
            'user_id' => $user->id,
            'work_date' => today()->toDateString(),
            'clock_in' => '09:00',
            'clock_out' => '18:00',
        ]);

        // 申請を2件作る
        \App\Models\CorrectionRequest::create([
            'attendance_id' => $attendance->id,
            'user_id' => $user->id,
            'status' => 'pending',
            'remarks' => 'テスト１',
            'new_clock_in' => '09:00',
            'new_clock_out' => '18:00',
        ]);

        \App\Models\CorrectionRequest::create([
            'attendance_id' => $attendance->id,
            'user_id' => $user->id,
            'status' => 'pending',
            'remarks' => 'テスト２',
            'new_clock_in' => '10:00',
            'new_clock_out' => '19:00',
        ]);

        $this->actingAs($user);

        $response = $this->get('/stamp_correction_request/list');
        $response->assertStatus(200);
        $response->assertSee('テスト１');
        $response->assertSee('テスト２');
    }

        /** @test */
    public function 「承認済み」に管理者が承認した修正申請が全て表示されている()
    {
        $admin = \App\Models\User::create([
            'name' => '管理者',
            'email' => 'admin3@test.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);

        $user = \App\Models\User::create([
            'name' => '一般',
            'email' => 'user3@test.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
        ]);

        $attendance = \App\Models\Attendance::create([
            'user_id' => $user->id,
            'work_date' => today()->toDateString(),
            'clock_in' => '09:00',
            'clock_out' => '18:00',
        ]);

        // ← ここポイント：correction_requestsを勤怠IDに紐づける
        $request = \App\Models\CorrectionRequest::create([
            'attendance_id' => $attendance->id,
            'user_id'       => $user->id,
            'status'        => 'approved',
            'remarks'       => '承認済みテスト',
            'new_clock_in'  => '08:00',
            'new_clock_out' => '17:00',
        ]);

        $this->actingAs($admin);

        // ← 勤怠IDでアクセス（ビューに合わせる）
        $response = $this->get(route('admin.approve', ['attendance_correct_request_id' => $attendance->id]));

        $response->assertStatus(200);
        $response->assertSee('承認済みテスト');
    }

    /** @test */
    public function 各申請の「詳細」を押下すると勤怠詳細画面に遷移する()
    {
        $user = \App\Models\User::create([
            'name' => '一般ユーザー',
            'email' => 'user4@test.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
        ]);

        $attendance = \App\Models\Attendance::create([
            'user_id' => $user->id,
            'work_date' => today()->toDateString(),
            'clock_in' => '10:40',
            'clock_out' => '17:40',
        ]);

        $this->actingAs($user);

        $response = $this->get("/admin/attendance/{$attendance->id}");
        $response->assertStatus(200);
        $response->assertSee($attendance->work_date->format('Y年'));
    }

}
