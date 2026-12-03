<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rapor extends Model
{
    use HasFactory;

    protected $with = ['wali', 'siswa'];

    protected $table = 'rapor';

    protected $fillable = ['slug', 'kelas', 'semester', 'tahun_ajaran', 'id_siswa', 'wali_id', 'nilai', 'is_validated'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_validated' => 'boolean',
        ];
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
