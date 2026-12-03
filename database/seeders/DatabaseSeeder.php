<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Only run our custom election seeder
        $this->call([
            ElectionSeeder::class,
        ]);
    }
}
