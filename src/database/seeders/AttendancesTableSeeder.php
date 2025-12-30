<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Attendance;

class AttendancesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = User::all();

        $dates = [];
        for ($i = 1; $i <= 30; $i++) {
            $dates[] = now()->subDays($i)->format('Y-m-d');
        }

        foreach ($users as $user) {

            $workDays = collect($dates)->shuffle()->take(rand(20, 25));

            foreach ($workDays as $day) {
                Attendance::factory()->create([
                    'user_id'   => $user->id,
                    'work_date' => $day,
                ]);
            }
        }
    }
}
