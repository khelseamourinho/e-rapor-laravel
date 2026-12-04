<?php

namespace Database\Factories;

use App\Models\Guru;
use App\Models\Rapor;
use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Str;

/**
 * @extends Factory<Rapor>
 */
class RaporFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $kelas = fake()->numberBetween(1, 6);
        $semester = fake()->randomElement(['Ganjil', 'Genap']);
        $tahunAwal = 2026 + ($kelas - 1);
        $tahunAkhir = $tahunAwal + 1;

        $nilai = [];
        $nilaiDasar = fake()->numberBetween(68, 91);

        foreach (array_keys(Rapor::DAFTAR_MAPEL) as $kode) {
            $variasi = fake()->randomElement([-8, -5.5, -3, -1.5, 0, 1.5, 3, 5.5, 8]);
            $skor = max(60.0, min(99.0, $nilaiDasar + $variasi));
            $nilai[$kode] = round($skor * 2) / 2;
        }

        return [
            'slug' => Str::slug("rapor-kelas-{$kelas}-semester-{$semester}-".fake()->unique()->numerify('###')),
            'tahun_ajaran' => "{$tahunAwal}/{$tahunAkhir}",
            'kelas' => $kelas,
            'id_siswa' => Siswa::factory(),
            'wali_id' => Guru::factory(),
            'semester' => $semester,
            'nilai' => Rapor::susunNilai($nilai),
            'is_validated' => false,
        ];
    }

    /**
     * State untuk mengenerate 12 data rapor berurutan dari Kelas 1 s/d 6 (Ganjil & Genap).
     */
    public function lulusSd(int $tahunMulai = 2026): static
    {
        $urutanRapor = [];

        for ($kelas = 1; $kelas <= 6; $kelas++) {
            $tahun1 = $tahunMulai + ($kelas - 1);
            $tahun2 = $tahun1 + 1;
            $tahunAjaran = "{$tahun1}/{$tahun2}";
            $waliId = Guru::factory();

            foreach (['Ganjil', 'Genap'] as $semester) {
                $urutanRapor[] = [
                    'slug' => Str::slug("rapor-kelas-{$kelas}-semester-{$semester}-{$tahun1}-{$tahun2}-".fake()->unique()->numerify('###')),
                    'tahun_ajaran' => $tahunAjaran,
                    'kelas' => $kelas,
                    'wali_id' => $waliId,
                    'semester' => $semester,
                ];
            }
        }

        return $this->state(new Sequence(...$urutanRapor));
    }
}
