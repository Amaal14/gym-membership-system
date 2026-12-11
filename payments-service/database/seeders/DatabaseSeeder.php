<?php

namespace Database\Seeders;

use App\Models\Payment;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // members are user ids 5 to 44. One payment for each membership,
    // with the same dates and types as the Membership seeder. No card data is saved, only the method.
    public function run(): void
    {
        $prices = ['monthly' => 200, 'quarterly' => 540, 'yearly' => 1800];
        $types = ['monthly', 'quarterly', 'yearly'];
        $methods = ['cash', 'card', 'transfer'];

        foreach (range(0, 39) as $i) {
            $memberId = $i + 5;
            $type = $types[$i % 3];
            $start = today()->subDays(($i * 11) % 75);

            Payment::create([
                'member_id' => $memberId,
                'amount' => $prices[$type],
                'payment_date' => $start->toDateString(),
                'method' => $methods[($i + 1) % 3],
                // a few new memberships are not paid yet
                'status' => $i % 7 == 4 ? 'pending' : 'paid',
            ]);

            // payment of the old membership (every third member)
            if ($i % 3 == 0) {
                Payment::create([
                    'member_id' => $memberId,
                    'amount' => $prices['quarterly'],
                    'payment_date' => $start->copy()->subMonths(4)->toDateString(),
                    'method' => $methods[$i % 3],
                    'status' => 'paid',
                ]);
            }

            // some members also pay for personal training sessions
            if ($i % 4 == 1) {
                Payment::create([
                    'member_id' => $memberId,
                    'amount' => 150,
                    'payment_date' => today()->subDays(($i * 13) % 150)->toDateString(),
                    'method' => 'card',
                    'status' => 'paid',
                ]);
            }
        }
    }
}
