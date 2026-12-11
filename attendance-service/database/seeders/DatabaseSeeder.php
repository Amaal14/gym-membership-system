<?php

namespace Database\Seeders;

use App\Models\AttendanceRecord;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // members are user ids 5 to 44 (from the Membership service)
    public function run(): void
    {
        // the last 8 weeks: every member comes 1 to 3 times a week
        foreach (range(5, 44) as $memberId) {
            $days = [1 + $memberId % 6, 1 + ($memberId + 2) % 6, 1 + ($memberId + 4) % 6];
            $timesPerWeek = 1 + $memberId % 3;

            for ($week = 0; $week < 8; $week++) {
                for ($k = 0; $k < $timesPerWeek; $k++) {
                    $in = today()->subWeeks($week)->subDays($days[$k])->setTime(6 + ($memberId + $k * 5) % 15, ($memberId * 7) % 60);

                    AttendanceRecord::create([
                        'member_id' => $memberId,
                        'check_in' => $in,
                        'check_out' => $in->copy()->addMinutes(45 + ($memberId * 3 + $week * 7) % 60),
                    ]);
                }
            }
        }

        // today: 8 visits, the last 4 members are still inside the gym
        foreach ([5, 6, 9, 12, 15, 18, 21, 24] as $k => $memberId) {
            $in = today()->setTime(7 + $k, 15);
            AttendanceRecord::create([
                'member_id' => $memberId,
                'check_in' => $in,
                'check_out' => $k < 4 ? $in->copy()->addMinutes(70) : null,
            ]);
        }
    }
}
