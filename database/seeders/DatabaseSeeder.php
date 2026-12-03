<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\Rapor;
use App\Models\Siswa;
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
        ]);

        Rapor::factory()
            ->recycle(Guru::all())
            ->recycle(Siswa::all())
            ->count(12)
            ->lulusSd()
            ->create();
    }
}
