<?php

namespace Database\Seeders;

use App\Models\Pengukuran;
use App\Models\Role;
use App\Models\Tip;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $nakesRole = Role::firstOrCreate(['nama_role' => Role::Nakes]);
        $penggunaRole = Role::firstOrCreate(['nama_role' => Role::Pengguna]);

        $pengguna = User::factory()->create([
            'nama' => 'Test User',
            'email' => 'test@example.com',
            'id_role' => $penggunaRole->id_role,
        ]);

        $pasienKedua = User::factory()->create([
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'id_role' => $penggunaRole->id_role,
        ]);

        $nakes = User::factory()->create([
            'nama' => 'Bidan Sari',
            'email' => 'nakes@example.com',
            'password' => 'password123',
            'id_role' => $nakesRole->id_role,
        ]);

        foreach ([$pengguna, $pasienKedua] as $user) {
            $this->seedPengukuranDanObat($user);
        }

        collect([
            [null, 'Ukur tensi di waktu yang sama', 'Ukur tekanan darah setiap hari di jam yang sama, setelah duduk tenang 5 menit, agar hasilnya bisa dibandingkan.'],
            [null, 'Kurangi garam', 'Batasi garam maksimal satu sendok teh per hari. Hindari makanan kemasan dan olahan yang tinggi natrium.'],
            ['normal', 'Pertahankan pola hidup sehat', 'Tensi Anda normal. Tetap olahraga 30 menit sehari, makan sayur dan buah, serta tidur cukup.'],
            ['meningkat', 'Mulai perhatikan berat badan', 'Tensi mulai meningkat. Menurunkan berat badan beberapa kilogram saja sudah bisa membantu menurunkan tekanan darah.'],
            ['hipertensi_1', 'Konsultasikan ke dokter', 'Tensi Anda masuk hipertensi tingkat 1. Periksakan diri ke dokter dan catat pengukuran rutin untuk dibawa saat kontrol.'],
            ['hipertensi_2', 'Jangan lewatkan obat', 'Tensi Anda masuk hipertensi tingkat 2. Minum obat sesuai resep dan segera ke IGD bila muncul nyeri dada atau sesak napas.'],
        ])->each(fn (array $tip) => Tip::create([
            'dibuat_oleh' => $nakes->id,
            'kategori' => $tip[0],
            'judul' => $tip[1],
            'isi' => $tip[2],
        ]));
    }

    /**
     * Isi riwayat pengukuran tensi dan catatan obat untuk satu user.
     */
    private function seedPengukuranDanObat(User $user): void
    {
        Pengukuran::factory()
            ->count(20)
            ->for($user, 'pengguna')
            ->create();

        $user->obat()->createMany([
            [
                'nama_obat' => 'Amlodipine',
                'dosis' => '5 mg',
                'aturan_pakai' => 'Sesudah makan',
                'frekuensi' => '1 kali sehari',
                'waktu_minum' => 'Pagi, 08.00',
                'tanggal_mulai' => now()->subMonth(),
                'catatan' => 'Resep dokter puskesmas.',
            ],
            [
                'nama_obat' => 'Captopril',
                'dosis' => '25 mg',
                'aturan_pakai' => 'Sebelum makan',
                'frekuensi' => '2 kali sehari',
                'waktu_minum' => 'Pagi dan malam',
                'tanggal_mulai' => now()->subWeek(),
                'tanggal_selesai' => now()->addWeeks(3),
            ],
            [
                'nama_obat' => 'Vitamin B Kompleks',
                'dosis' => '1 tablet',
                'aturan_pakai' => 'Sesudah makan',
                'frekuensi' => '1 kali sehari',
                'waktu_minum' => 'Siang',
                'tanggal_mulai' => now()->subMonths(2),
                'tanggal_selesai' => now()->subMonth(),
                'aktif' => false,
            ],
        ]);
    }
}
