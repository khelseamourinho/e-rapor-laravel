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

            foreach ($daftarSiswa as $siswa) {
                for ($kelas = 1; $kelas <= $kelasSaatIni; $kelas++) {
                    $tahunAwal = $tahunAktif - ($kelasSaatIni - $kelas);
                    $tahunAjaran = "{$tahunAwal}/".($tahunAwal + 1);
                    $wali = $guruAktif[$kelas - 1];

                    // Tahun ajaran lama dibuat lengkap (Ganjil & Genap) dan sudah tervalidasi.
                    // Tahun ajaran aktif (2026/2027) dibuat Ganjil saja dan belum divalidasi.
                    $daftarSemester = $tahunAwal < $tahunAktif ? ['Ganjil', 'Genap'] : ['Ganjil'];
                    $sudahValidasi = $tahunAwal < $tahunAktif;

                    foreach ($daftarSemester as $semester) {
                        Rapor::create([
                            'slug' => Str::slug("rapor-{$siswa->nisn}-kelas-{$kelas}-{$semester}-{$tahunAwal}"),
                            'tahun_ajaran' => $tahunAjaran,
                            'kelas' => (string) $kelas,
                            'id_siswa' => $siswa->id_siswa,
                            'wali_id' => $wali->id_guru,
                            'semester' => $semester,
                            'nilai' => fake()->numberBetween(75, 96),
                            'is_validated' => $sudahValidasi,
                        ]);
                    }
                }
            }
        }
    }
}
