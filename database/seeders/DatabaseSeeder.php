<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil UserSeeder
        $this->call(UserSeeder::class);
        $this->call(TenderSeeder::class);
        $this->call(VendorSeeder::class);
    }
}
