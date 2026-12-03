<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'username' => 'admin',
            'name' => 'Administrator',
            'role' => 'admin',
            'password' => 'password',
        ]);

        $this->call([
            GuruSeeder::class,
            SiswaSeeder::class,
            RaporSeeder::class,
        ]);
    }
}
