<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Database\Seeder;

class GuruSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 6 guru aktif tetap untuk masing-masing Kelas 1 s.d. 6, plus 1 guru nonaktif.
        $dataGuru = [
            [
                'name' => 'Budi Santoso, S.Pd.',
                'nip' => '198504122010011005',
                'status' => true,
            ],
            [
                'name' => 'Siti Aminah, M.Pd.',
                'nip' => '198809232014022003',
                'status' => true,
            ],
            [
                'name' => 'Ahmad Fauzi, S.Kom.',
                'nip' => '199011152019031008',
                'status' => true,
            ],
            [
                'name' => 'Rina Marlina, S.Si.',
                'nip' => '198207182008012011',
                'status' => true,
            ],
            [
                'name' => 'Hendra Wijaya, S.Pd.',
                'nip' => '198906102016031004',
                'status' => true,
            ],
            [
                'name' => 'Dewi Lestari, M.Pd.',
                'nip' => '199103202019022006',
                'status' => true,
            ],
            [
                'name' => 'Dedi Kurniawan, S.Pd.',
                'nip' => '199302282022211002',
                'status' => false,
            ],
        ];

        foreach ($dataGuru as $item) {
            // Buat akun user dulu agar guru bisa login memakai NIP.
            $user = User::create([
                'username' => $item['nip'],
                'name' => $item['name'],
                'role' => 'guru',
                'password' => 'password',
            ]);

            Guru::create([
                'user_id' => $user->id,
                'nip' => $item['nip'],
                'status' => $item['status'],
            ]);
        }
    }
}
