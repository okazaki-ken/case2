<?php

namespace Tests\Feature\Attendance;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Attendance;

/**
 * @group completed
 */
class ListTest extends TestCase
{
    use RefreshDatabase;

     /** @test */
    public function 自分が行った勤怠情報が全て表示されている()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

         $firstDay  = Carbon::now()->startOfMonth()->toDateString();
         $secondDay = Carbon::now()->startOfMonth()->addDay()->toDateString();

        $records = [
            Attendance::factory()->create([
                'user_id' => $user->id,
                'work_date' => $firstDay,
                'clock_in' => '09:00',
                'clock_out' => '18:00'
            ]),
            Attendance::factory()->create([
                'user_id' => $user->id,
                'work_date' => $secondDay,
                'clock_in' => '08:30',
                'clock_out' => '17:30'
            ]),
        ];

        $response = $this->get('/attendance/list');
        $response->assertStatus(200);

        foreach ($records as $r) {
            $response->assertSee(now()->format('Y/m'));
        $response->assertSee(date('m/d', strtotime($r->work_date)));
        $response->assertSee($r->clock_in);
        $response->assertSee($r->clock_out);
        }
    }

    /** @test */
    public function 勤怠一覧画面に遷移した際に現在の月が表示される()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $yearMonth = now()->format('Y/m'); // 2025/12 等

        $response = $this->get('/attendance/list');
        $response->assertStatus(200);
        $response->assertSee($yearMonth);
    }

    /** @test */
    public function 「前月」を押下した時に表示月の前月の情報が表示される()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $lastMonth = now()->subMonth()->format('Y-m');

        Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date' => $lastMonth . '-15',
            'clock_in' => '09:00',
            'clock_out' => '18:00',
        ]);

        $response = $this->get('/attendance/list?month='.$lastMonth);
        $response->assertStatus(200);
        $response->assertSee('09:00');
        $response->assertSee('18:00');
        $response->assertSee(now()->subMonth()->format('Y/m'));
    }

    /** @test */
    public function 「翌月」を押下した時に表示月の前月の情報が表示される()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $nextMonth = now()->addMonth()->format('Y-m');

        Attendance::factory()->create([
            'user_id' => $user->id,
            'work_date'=> $nextMonth . '-05',
            'clock_in' => '09:00',
            'clock_out'=> '18:00',
        ]);

        $response = $this->get('/attendance/list?month='.$nextMonth);
        $response->assertStatus(200);
        $response->assertSee('09:00');
        $response->assertSee('18:00');
        $response->assertSee(now()->addMonth()->format('Y/m'));
    }

    /** @test */
    public function 「詳細」を押下すると、その日の勤怠詳細画面に遷移する()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $attendance = Attendance::factory()->create([
            'user_id'  => $user->id,
            'work_date'=> now()->toDateString(),
            'clock_in' => '09:00',
        ]);

        $response = $this->get('/attendance/list');
        $response->assertSee('詳細');

        $detail = $this->get('/attendance/detail/'.$attendance->id);
        $detail->assertStatus(200);
        $detail->assertSee('09:00');
    }
}
