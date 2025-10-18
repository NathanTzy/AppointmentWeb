<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        $users = User::pluck('id')->toArray();

        // Pastikan ada user
        if (empty($users)) {
            $users[] = DB::table('users')->insertGetId([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => bcrypt('password'),
            ]);
        }

        $statuses = ['pending', 'on_going', 'done'];

        for ($i = 0; $i < 50; $i++) {
            $randomDate = $faker->dateTimeBetween('-6 months', '+2 months'); // acak antara 8 bulan

            $start = $faker->dateTimeBetween('09:00', '16:30');
            $end = (clone $start)->modify('+30 minutes');

            Appointment::create([
                'user_id' => $faker->randomElement($users),
                'name' => $faker->name(),
                'phone' => $faker->numerify('08##########'),
                'status' => $faker->randomElement($statuses),
                'date' => $randomDate->format('Y-m-d'),
                'start_time' => $start->format('H:i'),
                'end_time' => $end->format('H:i'),
            ]);
        }
    }
}
