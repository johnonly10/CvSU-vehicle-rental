<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MonthWeekDaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      
        $months = [
            ['name' => 'January'],
            ['name' => 'February'],
            ['name' => 'March'],
            ['name' => 'April'],
            ['name' => 'May'],
            ['name' => 'June'],
            ['name' => 'July'],
            ['name' => 'August'],
            ['name' => 'September'],
            ['name' => 'October'],
            ['name' => 'November'],
            ['name' => 'December'],                 
        ];

        DB::table('month_names')->insert($months);

        $weeks = [
            ['name' => 'Week 1'],
            ['name' => 'Week 2'],
            ['name' => 'Week 3'],
            ['name' => 'Week 4'],
            ['name' => 'Week 5'], 
            ['name' => 'Week 6'], 
        ];

        DB::table('week_names')->insert($weeks);

     
        $days = [
            ['name' => 'Monday'],
            ['name' => 'Tuesday'],
            ['name' => 'Wednesday'],
            ['name' => 'Thursday'],
            ['name' => 'Friday'],
            ['name' => 'Saturday'],
            ['name' => 'Sunday'],
        ];

        DB::table('day_names')->insert($days);
    }
}
