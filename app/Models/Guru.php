<?php

namespace App\Models;

use Database\Factories\GuruFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guru extends Model
{
    /** @use HasFactory<GuruFactory> */
    use HasFactory;

    protected $primaryKey = 'id_guru';

    protected $with = ['user'];

    protected $fillable = ['user_id', 'nip', 'status'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function rapor(): HasMany
    {
        return $this->hasMany(Rapor::class, 'wali_id', 'id_guru');
    }
}
