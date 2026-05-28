<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Panggil UserSeeder dan KategoriSeeder
        $this->call([
            KategoriSeeder::class,
            UserSeeder::class,
        ]);
    }
}