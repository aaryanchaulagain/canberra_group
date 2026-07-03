<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SiteSeeder::class,
            UserSeeder::class,
            MainSiteSeeder::class,
            CanberraAccountSeeder::class,
            CbrHomeLoanSeeder::class,
            CbrAdvisorySeeder::class,
        ]);
    }
}
