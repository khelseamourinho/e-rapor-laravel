<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rapor extends Model
{
    use HasFactory;

    /**
     * Urutan tetap mata pelajaran yang tidak boleh diubah saat disimpan atau ditampilkan.
     *
     * @var array<string, string>
     */
    public const DAFTAR_MAPEL = [
        'agama' => 'Agama',
        'ppkn' => 'PPKn',
        'bahasa_indonesia' => 'Bahasa Indonesia',
        'matematika' => 'Matematika',
        'ipa' => 'Ilmu Pengetahuan Alam',
        'ips' => 'Ilmu Pengetahuan Sosial',
        'bahasa_inggris' => 'Bahasa Inggris',
        'seni_budaya' => 'Seni Budaya',
        'pjok' => 'Pendidikan Jasmani, Olahraga dan Kesehatan',
    ];

    protected $with = ['wali', 'siswa'];

    protected $table = 'rapor';

    protected $fillable = ['slug', 'kelas', 'semester', 'tahun_ajaran', 'id_siswa', 'wali_id', 'nilai', 'is_validated'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'nilai' => 'array',
            'is_validated' => 'boolean',
        ];
    }

    /**
     * Buat array nilai awal untuk semua mata pelajaran sesuai urutan tetap.
     *
     * @return array<string, float>
     */
    public static function nilaiDefault(float|int $nilaiAwal = 0): array
    {
        $hasil = [];

        foreach (array_keys(self::DAFTAR_MAPEL) as $kode) {
            $hasil[$kode] = round((float) $nilaiAwal, 2);
        }

        return $hasil;
    }

    /**
     * Susun ulang array input nilai agar urutannya selalu mengikuti daftar mata pelajaran tetap.
     *
     * @param  array<string, mixed>  $input
     * @return array<string, float>
     */
    public static function susunNilai(array $input): array
    {
        $hasil = [];

        foreach (array_keys(self::DAFTAR_MAPEL) as $kode) {
            $hasil[$kode] = round((float) ($input[$kode] ?? 0), 2);
        }

        return $hasil;
    }

    /**
     * Pecah kolom nilai menjadi daftar mata pelajaran berurutan untuk ditampilkan atau diedit.
     *
     * @return list<array{kode: string, nama: string, nilai: float}>
     */
    public function daftarNilai(): array
    {
        $nilaiMentah = is_array($this->nilai) ? $this->nilai : [];
        $hasil = [];

        foreach (self::DAFTAR_MAPEL as $kode => $nama) {
            $hasil[] = [
                'kode' => $kode,
                'nama' => $nama,
                'nilai' => round((float) ($nilaiMentah[$kode] ?? 0), 2),
            ];
        }

        return $hasil;
    }

    /**
     * Hitung rata-rata dari seluruh nilai mata pelajaran.
     */
    public function rataRataNilai(): float
    {
        $daftarNilai = $this->daftarNilai();
        $total = array_sum(array_column($daftarNilai, 'nilai'));

        return round($total / count(self::DAFTAR_MAPEL), 2);
    }

    public function wali(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'wali_id', 'id_guru');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }
}
