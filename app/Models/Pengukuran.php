<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengukuran extends Model
{
    protected $table = 'pengukuran';

    protected $fillable = [
        'pengguna_id',
        'waktu_ukur',
        'sistolik',
        'diastolik',
        'nadi',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'waktu_ukur' => 'datetime',
            'sistolik' => 'integer',
            'diastolik' => 'integer',
            'nadi' => 'integer',
        ];
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }

    public static function tentukanStatus(int $sistolik, int $diastolik): string
    {
        if ($sistolik >= 140 || $diastolik >= 90) {
            return 'hipertensi_2';
        }

        if ($sistolik >= 130 || $diastolik >= 80) {
            return 'hipertensi_1';
        }

        if ($sistolik < 90 || $diastolik < 60) {
            return 'hipotensi';
        }

        if ($sistolik >= 120 && $sistolik <= 129 && $diastolik < 80) {
            return 'meningkat';
        }

        return 'normal';
    }

    public function namaStatus(): string
    {
        return match ($this->status) {
            'hipotensi' => 'Hipotensi',
            'normal' => 'Normal',
            'meningkat' => 'Meningkat',
            'hipertensi_1' => 'Hipertensi Tahap 1',
            'hipertensi_2' => 'Hipertensi Tahap 2',
            default => 'Tidak diketahui',
        };
    }

    public function warnaStatus(): string
    {
        return match ($this->status) {
            'hipotensi' => 'bg-blue-100 text-blue-700',
            'normal' => 'bg-green-100 text-green-700',
            'meningkat' => 'bg-yellow-100 text-yellow-700',
            'hipertensi_1' => 'bg-orange-100 text-orange-700',
            'hipertensi_2' => 'bg-red-100 text-red-700',
            default => 'bg-gray-100 text-gray-700',
        };
    }
}
