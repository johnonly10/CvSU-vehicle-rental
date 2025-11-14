<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{

    public function run(): void
    {

        $this->call([
            CarSeeder::class,
            AdminDemo::class,
            MonthWeekDaySeeder::class,
            ReservationsPaymentsSeeder:: class,
            ContactsTableSeeder:: class,
            MotorSeeder:: class,
            VanSeeder:: class,
        ]);

    }
}
