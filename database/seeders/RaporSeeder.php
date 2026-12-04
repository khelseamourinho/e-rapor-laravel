<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\Rapor;
use App\Models\Siswa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RaporSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Guru::where('status', true)->count() < 6) {
            $this->call(GuruSeeder::class);
        }

        if (Siswa::where('status', true)->count() < 30) {
            $this->call(SiswaSeeder::class);
        }

        // Ambil 6 guru aktif sebagai wali kelas tetap untuk Kelas 1 s.d. 6.
        $guruAktif = Guru::where('status', true)->orderBy('id_guru')->take(6)->get()->values();
        $siswaAktif = Siswa::where('status', true)->orderBy('id_siswa')->take(30)->get()->values();

        $tahunAktif = 2026;
        $kelompokSiswa = $siswaAktif->chunk(5)->values();

        // Kelompok 0 = Kelas 6, Kelompok 1 = Kelas 5, ..., Kelompok 5 = Kelas 1.
        foreach ($kelompokSiswa as $indexKelompok => $daftarSiswa) {
            $kelasSaatIni = 6 - $indexKelompok;

            foreach ($daftarSiswa->values() as $posisiDalamKelas => $siswa) {
                $profilSiswa = $this->buatProfilSiswa($indexKelompok, $posisiDalamKelas);

                for ($kelas = 1; $kelas <= $kelasSaatIni; $kelas++) {
                    $tahunAwal = $tahunAktif - ($kelasSaatIni - $kelas);
                    $tahunAjaran = "{$tahunAwal}/".($tahunAwal + 1);
                    $wali = $guruAktif[$kelas - 1];

                    // Tahun ajaran lama dibuat lengkap (Ganjil & Genap) dan sudah tervalidasi.
                    // Tahun ajaran aktif (2026/2027) dibuat Ganjil saja dan belum divalidasi.
                    $daftarSemester = $tahunAwal < $tahunAktif ? ['Ganjil', 'Genap'] : ['Ganjil'];
                    $sudahValidasi = $tahunAwal < $tahunAktif;

                    foreach ($daftarSemester as $semester) {
                        $nilai = $this->buatNilaiSemester(
                            $profilSiswa,
                            $kelas,
                            $semester
                        );

                        Rapor::create([
                            'slug' => Str::slug("rapor-{$siswa->nisn}-kelas-{$kelas}-{$semester}-{$tahunAwal}"),
                            'tahun_ajaran' => $tahunAjaran,
                            'kelas' => (string) $kelas,
                            'id_siswa' => $siswa->id_siswa,
                            'wali_id' => $wali->id_guru,
                            'semester' => $semester,
                            'nilai' => $nilai,
                            'is_validated' => $sudahValidasi,
                        ]);
                    }
                }
            }
        }
    }

    /**
     * Buat profil akademik unik per siswa agar nilai tiap siswa memiliki karakter dan kekuatan mapel berbeda.
     *
     * @return array{dasar: float, kecenderungan: array<string, float>, tren_tahunan: float}
     */
    private function buatProfilSiswa(int $indexKelompok, int $posisiDalamKelas): array
    {
        $matriksDasarKelas = [
            [90.5, 76.0, 84.5, 69.5, 81.0],
            [78.5, 91.0, 71.5, 86.0, 82.0],
            [85.0, 68.5, 89.5, 79.0, 74.5],
            [73.0, 87.5, 80.5, 92.0, 70.0],
            [88.5, 75.5, 67.5, 83.5, 79.5],
            [81.5, 90.0, 75.0, 71.0, 86.5],
        ];

        $polaMinatMapel = [
            [
                'agama' => 1.5,
                'ppkn' => 1.0,
                'bahasa_indonesia' => 1.0,
                'matematika' => 6.0,
                'ipa' => 5.5,
                'ips' => -1.0,
                'bahasa_inggris' => -2.5,
                'seni_budaya' => -4.5,
                'pjok' => -2.0,
            ],
            [
                'agama' => 2.0,
                'ppkn' => 1.5,
                'bahasa_indonesia' => 6.0,
                'matematika' => -6.5,
                'ipa' => -4.0,
                'ips' => 2.0,
                'bahasa_inggris' => 6.5,
                'seni_budaya' => 5.0,
                'pjok' => -1.0,
            ],
            [
                'agama' => 5.0,
                'ppkn' => 5.5,
                'bahasa_indonesia' => 2.5,
                'matematika' => -4.0,
                'ipa' => -2.0,
                'ips' => 6.0,
                'bahasa_inggris' => -3.5,
                'seni_budaya' => 1.0,
                'pjok' => 2.5,
            ],
            [
                'agama' => 2.0,
                'ppkn' => -1.5,
                'bahasa_indonesia' => -1.0,
                'matematika' => -5.5,
                'ipa' => -4.0,
                'ips' => -2.0,
                'bahasa_inggris' => -4.5,
                'seni_budaya' => 6.0,
                'pjok' => 7.5,
            ],
            [
                'agama' => 3.0,
                'ppkn' => 2.5,
                'bahasa_indonesia' => 3.0,
                'matematika' => 3.5,
                'ipa' => 3.0,
                'ips' => 2.0,
                'bahasa_inggris' => -5.0,
                'seni_budaya' => -1.5,
                'pjok' => 1.5,
            ],
            [
                'agama' => 0.5,
                'ppkn' => -4.5,
                'bahasa_indonesia' => -1.5,
                'matematika' => 3.0,
                'ipa' => 5.5,
                'ips' => -4.0,
                'bahasa_inggris' => 1.5,
                'seni_budaya' => 2.0,
                'pjok' => 6.0,
            ],
        ];

        $nilaiDasar = $matriksDasarKelas[$indexKelompok % count($matriksDasarKelas)][$posisiDalamKelas % 5];
        $pola = $polaMinatMapel[($indexKelompok + $posisiDalamKelas) % count($polaMinatMapel)];

        $kecenderungan = [];
        foreach (array_keys(Rapor::DAFTAR_MAPEL) as $kode) {
            $variasiPersonal = fake()->randomElement([-2.5, -2.0, -1.5, -1.0, -0.5, 0.0, 0.5, 1.0, 1.5, 2.0, 2.5]);
            $kecenderungan[$kode] = ($pola[$kode] ?? 0.0) + $variasiPersonal;
        }

        return [
            'dasar' => $nilaiDasar,
            'kecenderungan' => $kecenderungan,
            'tren_tahunan' => fake()->randomElement([-0.4, 0.0, 0.3, 0.6, 0.9]),
        ];
    }

    /**
     * Hitung daftar nilai satu semester berdasarkan profil siswa, kenaikan kelas, dan variasi semester.
     *
     * @param  array{dasar: float, kecenderungan: array<string, float>, tren_tahunan: float}  $profilSiswa
     * @return array<string, float>
     */
    private function buatNilaiSemester(array $profilSiswa, int $kelas, string $semester): array
    {
        $penyesuaianKelas = ($kelas - 1) * $profilSiswa['tren_tahunan'];
        $penyesuaianSemester = $semester === 'Genap' ? fake()->randomElement([0.0, 0.5, 1.0, 1.5, 2.0]) : 0.0;
        $nilai = [];

        foreach (array_keys(Rapor::DAFTAR_MAPEL) as $kode) {
            $fluktuasi = fake()->randomElement([-3.5, -3.0, -2.5, -2.0, -1.5, -1.0, -0.5, 0.0, 0.5, 1.0, 1.5, 2.0, 2.5, 3.0, 3.5]);
            $skorMentah = $profilSiswa['dasar']
                + ($profilSiswa['kecenderungan'][$kode] ?? 0.0)
                + $penyesuaianKelas
                + $penyesuaianSemester
                + $fluktuasi;

            $skorTerbatas = max(60.0, min(99.0, $skorMentah));
            $nilai[$kode] = round($skorTerbatas * 2) / 2;
        }

        return Rapor::susunNilai($nilai);
    }
}
