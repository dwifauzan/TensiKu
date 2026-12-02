<?php

namespace App\Models;

use Database\Factories\PengukuranFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

class Pengukuran extends Model
{
    /** @use HasFactory<PengukuranFactory> */
    use HasFactory;

    protected $table = 'pengukuran';

    /**
     * Penjelasan tiap status untuk pasien, sesuai tabel "Kategori Status" di README.
     */
    public const KETERANGAN_STATUS = [
        'normal' => 'Sistolik di bawah 120 dan diastolik di bawah 80 mmHg. Pertahankan pola hidup sehat.',
        'meningkat' => 'Sistolik 120–129 dan diastolik di bawah 80 mmHg. Mulai perhatikan pola makan dan aktivitas.',
        'hipertensi_1' => 'Sistolik 130–139 atau diastolik 80–89 mmHg. Konsultasikan dengan tenaga kesehatan.',
        'hipertensi_2' => 'Sistolik 140 ke atas atau diastolik 90 ke atas mmHg. Segera periksa ke tenaga kesehatan.',
    ];

    protected $fillable = [
        'pengguna_id',
        'waktu_ukur',
        'sistolik',
        'diastolik',
        'nadi',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'waktu_ukur' => 'datetime',
        ];
    }

    /**
     * Status selalu dihitung ulang dari angka tensi setiap kali disimpan.
     */
    protected static function booted(): void
    {
        static::saving(function (Pengukuran $pengukuran) {
            $pengukuran->status = self::hitungStatus($pengukuran->sistolik, $pengukuran->diastolik);
        });
    }

    /**
     * Kategori tensi sesuai tabel "Kategori Status" di README; kategori tertinggi yang menang.
     */
    public static function hitungStatus(int $sistolik, int $diastolik): string
    {
        return match (true) {
            $sistolik >= 140 || $diastolik >= 90 => 'hipertensi_2',
            $sistolik >= 130 || $diastolik >= 80 => 'hipertensi_1',
            $sistolik >= 120 => 'meningkat',
            default => 'normal',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return Tip::KATEGORI[$this->status];
    }

    /**
     * Obat pasien yang sedang diminum pada tanggal pengukuran ini.
     * Obat yang ditandai selesai tanpa tanggal selesai dianggap berhenti pada hari ditandai.
     *
     * @return Collection<int, Obat>
     */
    public function obatSaatDiukur(): Collection
    {
        $tanggalUkur = $this->waktu_ukur->toDateString();

        return $this->pengguna->obat->filter(function (Obat $obat) use ($tanggalUkur) {
            $selesai = $obat->tanggal_selesai ?? ($obat->aktif ? null : $obat->updated_at);

            return $obat->tanggal_mulai !== null
                && $obat->tanggal_mulai->toDateString() <= $tanggalUkur
                && ($selesai === null || $selesai->toDateString() >= $tanggalUkur);
        })->values();
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengguna_id');
    }
}
