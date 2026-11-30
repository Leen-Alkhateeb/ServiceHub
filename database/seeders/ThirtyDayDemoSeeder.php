<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ThirtyDayDemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(StartupDemoSeeder::class);
    }
}
