<?php

namespace Database\Factories;

use App\Models\Attendance;
use Illuminate\Database\Eloquent\Factories\Factory;

class AttendanceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */

    protected $model = Attendance::class;

    
    public function definition()
    {
        $clockIn = $this->faker->dateTimeBetween('09:00', '12:00');
        $clockOut = (clone $clockIn)->modify('+' . rand(4, 8) . ' hours');


        return [
            'user_id'   => \App\Models\User::factory(),
            'work_date' => now()->toDateString(),
            'clock_in'  => $clockIn->format('H:i'),
            'clock_out' => $clockOut->format('H:i'),
            'is_correction_pending' => false,
        ];
    }
}
