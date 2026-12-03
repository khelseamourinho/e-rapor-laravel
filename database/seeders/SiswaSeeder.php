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
        // 30 siswa aktif (5 siswa untuk setiap tingkat Kelas 6 s.d. Kelas 1).
        $namaSiswaAktif = [
            // Kelompok Kelas 6
            'Andi Pratama',
            'Putri Lestari',
            'Rizky Ramadhan',
            'Nabila Azzahra',
            'Bagas Saputra',
            // Kelompok Kelas 5
            'Salsa Amelia',
            'Dimas Prakoso',
            'Aulia Rahmawati',
            'Reza Mahendra',
            'Kirana Putri',
            // Kelompok Kelas 4
            'Farhan Hidayat',
            'Melati Kusuma',
            'Ilham Setiawan',
            'Zahra Maharani',
            'Galih Permana',
            // Kelompok Kelas 3
            'Nadia Salsabila',
            'Kevin Wijaya',
            'Citra Anggraini',
            'Rafi Alfarizi',
            'Tiara Indah',
            // Kelompok Kelas 2
            'Alif Nugraha',
            'Bunga Septiani',
            'Daffa Kurnia',
            'Syifa Fauziah',
            'Yoga Pratama',
            // Kelompok Kelas 1
            'Kania Puspita',
            'Farel Aditya',
            'Laila Khairunnisa',
            'Bima Sanjaya',
            'Safira Wulandari',
        ];

        foreach ($namaSiswaAktif as $index => $nama) {
            $nisn = sprintf('00812345%02d', $index + 1);

            // Buat akun user dulu agar siswa bisa login memakai NISN.
            $user = User::create([
                'username' => $nisn,
                'name' => $nama,
                'role' => 'siswa',
                'password' => 'password',
            ]);

            Siswa::create([
                'user_id' => $user->id,
                'nisn' => $nisn,
                'status' => true,
            ]);
        }

        // 1 siswa nonaktif tambahan untuk kebutuhan uji login akun nonaktif.
        $userNonaktif = User::create([
            'username' => '0081234599',
            'name' => 'Fajar Nugroho',
            'role' => 'siswa',
            'password' => 'password',
        ]);

        Siswa::create([
            'user_id' => $userNonaktif->id,
            'nisn' => '0081234599',
            'status' => false,
        ]);
    }
}
