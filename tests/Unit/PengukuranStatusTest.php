<?php

namespace Tests\Unit;

use App\Models\Pengukuran;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class PengukuranStatusTest extends TestCase
{
    #[DataProvider('statusTekananDarah')]
    public function test_status_tekanan_darah_ditentukan_dengan_benar(int $sistolik, int $diastolik, string $status): void
    {
        $this->assertSame($status, Pengukuran::tentukanStatus($sistolik, $diastolik));
    }

    public static function statusTekananDarah(): array
    {
        return [
            'hipotensi berdasarkan sistolik' => [85, 70, 'hipotensi'],
            'hipotensi berdasarkan diastolik' => [100, 55, 'hipotensi'],
            'hipertensi tetap diprioritaskan pada nilai tinggi' => [85, 95, 'hipertensi_2'],
            'normal' => [115, 75, 'normal'],
            'meningkat' => [125, 78, 'meningkat'],
            'hipertensi tahap satu' => [135, 85, 'hipertensi_1'],
            'hipertensi tahap dua' => [145, 95, 'hipertensi_2'],
        ];
    }
}
