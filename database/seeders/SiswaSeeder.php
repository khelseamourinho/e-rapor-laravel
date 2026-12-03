<?php

namespace Database\Seeders;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dataSiswa = [
            [
                'name' => 'Andi Pratama',
                'nisn' => '0081234501',
                'status' => true,
            ],
            [
                'name' => 'Putri Lestari',
                'nisn' => '0081234502',
                'status' => true,
            ],
            [
                'name' => 'Rizky Ramadhan',
                'nisn' => '0081234503',
                'status' => true,
            ],
            [
                'name' => 'Nabila Azzahra',
                'nisn' => '0081234504',
                'status' => true,
            ],
            [
                'name' => 'Fajar Nugroho',
                'nisn' => '0081234505',
                'status' => false,
            ],
        ];

        foreach ($dataSiswa as $item) {
            // Buat akun user dulu agar siswa bisa login menggunakan NISN.
            $user = User::create([
                'username' => $item['nisn'],
                'name' => $item['name'],
                'role' => 'siswa',
                'password' => 'password',
            ]);

            Siswa::create([
                'user_id' => $user->id,
                'nisn' => $item['nisn'],
                'status' => $item['status'],
            ]);
        }
    }
}
