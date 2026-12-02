<?php

namespace Tests\Feature;

use App\Models\Pengukuran;
use App\Models\Tip;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PengukuranControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{int, int, string}>
     */
    public static function batasStatus(): array
    {
        return [
            'normal' => [119, 79, 'normal'],
            'meningkat bawah' => [120, 79, 'meningkat'],
            'meningkat atas' => [129, 79, 'meningkat'],
            'hipertensi 1 dari sistolik' => [130, 70, 'hipertensi_1'],
            'hipertensi 1 dari diastolik' => [110, 80, 'hipertensi_1'],
            'diastolik lebih tinggi menang' => [125, 85, 'hipertensi_1'],
            'hipertensi 2 dari sistolik' => [140, 70, 'hipertensi_2'],
            'hipertensi 2 dari diastolik' => [118, 90, 'hipertensi_2'],
        ];
    }

    #[DataProvider('batasStatus')]
    public function test_status_follows_the_readme_categories(int $sistolik, int $diastolik, string $status): void
    {
        $this->assertSame($status, Pengukuran::hitungStatus($sistolik, $diastolik));
    }

    public function test_nakes_can_record_a_measurement_for_a_pasien_and_status_is_calculated(): void
    {
        $this->withoutVite();
        $user = User::factory()->pasien()->create();
        $this->actingAs(User::factory()->nakes()->create());

        $this->get(route('pengukuran.create'))->assertOk()->assertSee('Simpan Pengukuran');

        $this->post(route('pengukuran.store'), [
            'pengguna_id' => $user->id,
            'waktu_ukur' => '2026-11-29T07:30',
            'sistolik' => 135,
            'diastolik' => 85,
            'nadi' => '',
            'catatan' => '',
        ])->assertRedirect(route('pengukuran.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('pengukuran', [
            'pengguna_id' => $user->id,
            'sistolik' => 135,
            'status' => 'hipertensi_1',
        ]);

        $this->get(route('pengukuran.index'))->assertOk()->assertSee($user->nama);

        $this->actingAs($user)->get(route('pengukuran.index'))->assertOk()
            ->assertSee('135/85')
            ->assertSee('Hipertensi Tingkat 1')
            ->assertDontSee('+ Tambah Pengukuran')
            ->assertSee('Lihat Detail')
            ->assertSee(Pengukuran::KETERANGAN_STATUS['hipertensi_1'])
            ->assertSee(route('tips.index', ['kategori' => 'hipertensi_1']), false);
    }

    public function test_status_is_recalculated_on_update(): void
    {
        $user = User::factory()->pasien()->create();
        $pengukuran = Pengukuran::factory()->for($user, 'pengguna')->create(['sistolik' => 150, 'diastolik' => 95]);

        $this->actingAs(User::factory()->nakes()->create())->put(route('pengukuran.update', $pengukuran), [
            'pengguna_id' => $user->id,
            'waktu_ukur' => '2026-11-29T07:30',
            'sistolik' => 115,
            'diastolik' => 75,
        ])->assertRedirect(route('pengukuran.index'));

        $this->assertSame('normal', $pengukuran->fresh()->status);
    }

    public function test_diastolic_must_be_lower_than_systolic(): void
    {
        $this->actingAs(User::factory()->nakes()->create())->post(route('pengukuran.store'), [
            'pengguna_id' => User::factory()->pasien()->create()->id,
            'waktu_ukur' => '2026-11-29T07:30',
            'sistolik' => 80,
            'diastolik' => 90,
        ])->assertSessionHasErrors('diastolik');

        $this->assertDatabaseCount('pengukuran', 0);
    }

    public function test_pasien_cannot_add_or_change_measurements(): void
    {
        $pasien = User::factory()->pasien()->create();
        $pengukuran = Pengukuran::factory()->for($pasien, 'pengguna')->create();
        $this->actingAs($pasien);

        $this->get(route('pengukuran.create'))->assertForbidden();
        $this->post(route('pengukuran.store'), ['pengguna_id' => $pasien->id])->assertForbidden();
        $this->get(route('pengukuran.edit', $pengukuran))->assertForbidden();
        $this->delete(route('pengukuran.destroy', $pengukuran))->assertForbidden();

        $this->assertModelExists($pengukuran);
    }

    public function test_detail_shows_obat_taken_on_that_date_and_matching_tips(): void
    {
        $this->withoutVite();
        $pasien = User::factory()->pasien()->create();
        Pengukuran::factory()->for($pasien, 'pengguna')->create([
            'waktu_ukur' => '2026-11-15 08:00',
            'sistolik' => 145,
            'diastolik' => 92,
        ]);

        $obat = fn (string $nama, string $mulai, ?string $selesai, bool $aktif = true) => $pasien->obat()->create([
            'nama_obat' => $nama,
            'dosis' => '5 mg',
            'aturan_pakai' => 'Sesudah makan',
            'tanggal_mulai' => $mulai,
            'tanggal_selesai' => $selesai,
            'aktif' => $aktif,
        ]);
        $obat('Amlodipine', '2026-11-01', null);
        $obat('Captopril', '2026-11-15', '2026-11-15');
        $obat('Belum Mulai', '2026-11-16', null);
        $obat('Sudah Selesai', '2026-10-01', '2026-11-14', false);

        $nakes = User::factory()->nakes()->create();
        Tip::create(['dibuat_oleh' => $nakes->id, 'kategori' => 'hipertensi_2', 'judul' => 'Jangan lewatkan obat', 'isi' => '-']);
        Tip::create(['dibuat_oleh' => $nakes->id, 'kategori' => 'normal', 'judul' => 'Tips orang sehat', 'isi' => '-']);

        $this->actingAs($pasien)->get(route('pengukuran.index'))
            ->assertSee('Amlodipine')
            ->assertSee('Captopril')
            ->assertDontSee('Belum Mulai')
            ->assertDontSee('Sudah Selesai')
            ->assertSee('Jangan lewatkan obat')
            ->assertDontSee('Tips orang sehat');
    }

    public function test_pasien_only_sees_their_own_measurements(): void
    {
        $this->withoutVite();
        $pasien = User::factory()->pasien()->create();
        Pengukuran::factory()->for($pasien, 'pengguna')->create(['sistolik' => 111, 'diastolik' => 71]);
        Pengukuran::factory()->create(['sistolik' => 155, 'diastolik' => 95]);

        $this->actingAs($pasien)->get(route('pengukuran.index'))
            ->assertSee('111/71')
            ->assertDontSee('155/95');
    }
}
