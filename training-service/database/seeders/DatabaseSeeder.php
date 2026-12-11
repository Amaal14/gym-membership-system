<?php

namespace Database\Seeders;

use App\Models\WorkoutPlan;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // members are user ids 5 to 44, trainers are user ids 2, 3 and 4 (from the Membership service)
    public function run(): void
    {
        $plans = [
            ['Beginner full body', 'Train 3 times a week', "Squats 3x12\nPush ups 3x10\nPlank 3x30 sec"],
            ['Weight loss plan', 'Lose 5 kg in 2 months', "Jumping jacks 4x20\nLunges 3x12\nTreadmill 20 min"],
            ['Core and flexibility', 'Better posture', "Plank 3x40 sec\nCrunches 3x15\nStretching 10 min"],
            ['Strength builder', 'Get stronger', "Deadlift 4x8\nSquats 4x10\nShoulder press 3x10"],
            ['Cardio starter', 'Better stamina', "Bike 15 min\nJump rope 3x50\nBurpees 3x10"],
            ['Upper body', 'Stronger arms and back', "Pull downs 3x12\nBicep curls 3x12\nTriceps dips 3x10"],
            ['Lower body', 'Stronger legs', "Leg press 4x10\nGlute bridge 3x15\nCalf raises 3x20"],
            ['Yoga and balance', 'Relax and stretch', "Sun salutation 5 rounds\nTree pose 3x30 sec\nBreathing 5 min"],
        ];

        foreach (range(5, 44) as $i => $memberId) {
            $plan = $plans[$i % 8];
            WorkoutPlan::create([
                'member_id' => $memberId,
                'trainer_id' => ($i % 3) + 2,
                'title' => $plan[0],
                'goal' => $plan[1],
                'exercises' => $plan[2],
                'start_date' => today()->subDays(($i * 5) % 170)->toDateString(),
            ]);

            // half of the members also have an older plan
            if ($i % 2 == 1) {
                $old = $plans[($i + 3) % 8];
                WorkoutPlan::create([
                    'member_id' => $memberId,
                    'trainer_id' => (($i + 1) % 3) + 2,
                    'title' => $old[0],
                    'goal' => $old[1],
                    'exercises' => $old[2],
                    'start_date' => today()->subDays(60 + ($i * 7) % 110)->toDateString(),
                ]);
            }
        }
    }
}
