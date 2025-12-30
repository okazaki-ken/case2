<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use App\Models\Attendance;
use App\Models\CorrectionRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * @group completed
 */
class AdminCorrectionRequestTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function 承認待ちの修正申請が全て表示されている()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();

        $attendance = Attendance::create([
            'user_id' => $user->id,
            'work_date' => today(),
            'clock_in' => '09:00',
            'clock_out' => '18:00',
            'remarks' => '元データ',
            'is_correction_pending' => true,
        ]);

        CorrectionRequest::create([
            'attendance_id' => $attendance->id,
            'user_id' => $user->id,
            'new_clock_in' => '08:30',
            'new_clock_out' => '17:30',
            'remarks' => '修正テスト',
            'status' => 'pending',
        ]);

        $this->actingAs($admin);

        $response = $this->get('/stamp_correction_request/list?status=pending');
        $response->assertStatus(200);
        $response->assertSee('修正テスト');
        $response->assertSee('承認待ち'); 
    }

    /** @test */
    public function 承認済みの修正申請が全て表示されている()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();

        $attendance = Attendance::create([
            'user_id' => $user->id,
            'work_date' => today(),
            'clock_in' => '09:00',
            'clock_out' => '18:00',
            'remarks' => '元データ',
            'is_correction_pending' => false,
        ]);

        CorrectionRequest::create([
            'attendance_id' => $attendance->id,
            'user_id' => $user->id,
            'new_clock_in' => '08:00',
            'new_clock_out' => '17:00',
            'remarks' => '承認済みテスト',
            'status' => 'approved',
        ]);

        $this->actingAs($admin);

        $response = $this->get('/stamp_correction_request/list?status=approved');
        $response->assertStatus(200);
        $response->assertSee('承認済みテスト');
        $response->assertSee('承認済み');
    }

    /** @test */
    public function 修正申請の詳細内容が正しく表示されている()
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();

        $attendance = Attendance::create([
            'user_id' => $user->id,
            'work_date' => '2025-01-10',
            'clock_in' => '09:00',
            'clock_out' => '18:00',
            'remarks' => '元データ',
            'is_correction_pending' => true,
        ]);

        $request = CorrectionRequest::create([
            'attendance_id' => $attendance->id,
            'user_id' => $user->id,
            'new_clock_in' => '08:00',
            'new_clock_out' => '17:00',
            'remarks' => '確認テスト',
            'status' => 'pending',
        ]);

        $this->actingAs($admin);

        $response = $this->get("/stamp_correction_request/approve/{$attendance->id}");
        $response->assertStatus(200);
        $response->assertSee('確認テスト');
        $response->assertSee('08:00');
        $response->assertSee('17:00');
    }

            /** @test */
    public function 修正申請の承認処理が正しく行われる()
    {
        // 管理者ユーザー
        $admin = User::create([
            'name' => '管理者',
            'email' => 'admin3@test.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);

        // 一般ユーザー
        $user = User::create([
            'name' => '一般',
            'email' => 'user3@test.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
        ]);

        // 勤怠データ
        $attendance = Attendance::create([
            'user_id' => $user->id,
            'work_date' => today()->toDateString(),
            'clock_in' => '09:00',
            'clock_out' => '18:00',
        ]);

        // 承認済みの修正申請
        $request = CorrectionRequest::create([
            'attendance_id' => $attendance->id,
            'user_id' => $user->id,
            'status' => 'approved',
            'remarks' => '承認済みテスト',
            'new_clock_in' => '08:00',
            'new_clock_out' => '17:00',
        ]);

        // 管理者ログイン
        $this->actingAs($admin);

        $response = $this->post("/stamp_correction_request/approve/{$attendance->id}");

        $response->assertRedirect(route('admin.approve', $attendance->id));
        $this->assertEquals('approved', $request->fresh()->status);
        $attendance = $attendance->fresh();
        $this->assertEquals('08:00', $attendance->clock_in);
        $this->assertEquals('17:00', $attendance->clock_out);
        $this->assertEquals('承認済みテスト', $attendance->remarks);
    }
}