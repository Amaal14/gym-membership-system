<?php

namespace Database\Seeders;

use App\Models\Membership;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // the ids are fixed because the other 3 services use them:
    // 1 = admin, 2-4 = trainers, 5-44 = members. The password of all accounts is: password
    public function run(): void
    {
        User::create(['user_id' => 1, 'name' => 'Amaal Alhubaishi', 'email' => 'admin@gym.com', 'password' => 'password', 'role' => 'admin', 'phone' => '0550000001']);

        $trainers = ['Reem Alotaibi', 'Hessa Alzahrani', 'Lama Alshehri'];
        foreach ($trainers as $i => $name) {
            User::create([
                'user_id' => $i + 2,
                'name' => $name,
                'email' => $i == 0 ? 'trainer@gym.com' : 'trainer'.($i + 1).'@gym.com',
                'password' => 'password',
                'role' => 'trainer',
                'phone' => '055000000'.($i + 2),
            ]);
        }

        $members = [
            'Sara Alqahtani', 'Fatimah Alghamdi', 'Maha Aldosari', 'Shahad Almutairi', 'Joud Alanazi',
            'Raghad Alshammari', 'Dana Alsubaie', 'Lujain Alyami', 'Wejdan Alharthi', 'Ghada Albalawi',
            'Nouf Alrashidi', 'Hind Alenezi', 'Reema Alomari', 'Haya Alsahli', 'Asma Alhazmi',
            'Lama Alqurashi', 'Mashael Alshehri', 'Rawan Alzahrani', 'Abeer Almalki', 'Sultana Alharbi',
            'Atheer Alotaibi', 'Bayan Alghamdi', 'Ruba Aljohani', 'Jana Alamri', 'Leen Alsharif',
            'Yara Alkhaldi', 'Arwa Alqahtani', 'Deema Almutairi', 'Razan Alshammari', 'Taif Alsubaie',
            'Nada Alyami', 'Afnan Alharthi', 'Hanan Albalawi', 'Manal Alrashidi', 'Amal Alenezi',
            'Shatha Alomari', 'Sadeem Alsahli', 'Kholoud Alhazmi', 'Ghaida Alqurashi', 'Lina Almalki',
        ];
        $types = ['monthly', 'quarterly', 'yearly'];

        foreach ($members as $i => $name) {
            $id = $i + 5;
            User::create([
                'user_id' => $id,
                'name' => $name,
                'email' => $i == 0 ? 'member@gym.com' : 'member'.($i + 1).'@gym.com',
                'password' => 'password',
                'role' => 'member',
                'phone' => '0550000'.str_pad($id, 3, '0', STR_PAD_LEFT),
            ]);

            // the current membership (the Payments seeder uses the same dates)
            $type = $types[$i % 3];
            $start = today()->subDays(($i * 11) % 75);
            $end = $start->copy()->addMonths(Membership::$months[$type]);
            Membership::create([
                'user_id' => $id,
                'type' => $type,
                'start_date' => $start,
                'end_date' => $end,
                'status' => $i % 13 == 7 ? 'cancelled' : ($end->isPast() ? 'expired' : 'active'),
            ]);

            // every third member also has an old membership (renewal history)
            if ($i % 3 == 0) {
                $oldStart = $start->copy()->subMonths(4);
                Membership::create([
                    'user_id' => $id,
                    'type' => 'quarterly',
                    'start_date' => $oldStart,
                    'end_date' => $oldStart->copy()->addMonths(3),
                    'status' => 'expired',
                ]);
            }
        }
    }
}
