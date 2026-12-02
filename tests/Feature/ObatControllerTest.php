<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ObatControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_nakes_can_create_obat_for_a_pasien_who_sees_it_in_the_list_and_dashboard(): void
    {
        $this->withoutVite();
        $user = User::factory()->pasien()->create();
        $this->actingAs(User::factory()->nakes()->create());

        $this->get(route('obat.create'))
            ->assertOk()
            ->assertSee('Simpan Obat')
            ->assertSee('Contoh: 5 mg atau 1 tablet')
            ->assertSee('Tanggal Selesai (opsional)');

        $this->post(route('obat.store'), [
            'pengguna_id' => $user->id,
            'nama_obat' => 'Amlodipine',
            'dosis' => '5 mg',
            'aturan_pakai' => 'Sesudah makan',
            'frekuensi' => '1x sehari',
            'waktu_minum' => 'Pagi',
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_selesai' => '',
            'catatan' => '',
        ])->assertRedirect(route('obat.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('obat', [
            'pengguna_id' => $user->id,
            'nama_obat' => 'Amlodipine',
            'aktif' => true,
        ]);

        $this->actingAs($user);
        $this->get(route('obat.index'))->assertOk()->assertSee('Amlodipine')->assertDontSee('+ Tambah Obat');
        $this->get(route('dashboard'))->assertOk()->assertSee('Amlodipine');
    }

    public function test_invalid_end_date_shows_its_error_on_the_form(): void
    {
        $this->withoutVite();
        $pasien = User::factory()->pasien()->create();
        $this->actingAs(User::factory()->nakes()->create());

        $this->from(route('obat.create'))->followingRedirects()->post(route('obat.store'), [
            'pengguna_id' => $pasien->id,
            'nama_obat' => 'Amlodipine',
            'dosis' => '5 mg',
            'aturan_pakai' => 'Sesudah makan',
            'frekuensi' => '1 kali sehari',
            'waktu_minum' => 'Pagi',
            'tanggal_mulai' => '2026-11-27',
            'tanggal_selesai' => '2026-11-26',
        ])->assertOk()
            ->assertSee('tanggal_selesai-error', false);

        $this->assertDatabaseCount('obat', 0);
    }

    public function test_pasien_cannot_add_change_or_finish_obat(): void
    {
        $pasien = User::factory()->pasien()->create();
        $obat = $pasien->obat()->create([
            'nama_obat' => 'Amlodipine',
            'dosis' => '5 mg',
            'aturan_pakai' => 'Sesudah makan',
            'tanggal_mulai' => now(),
        ]);
        $this->actingAs($pasien);

        $this->get(route('obat.create'))->assertForbidden();
        $this->post(route('obat.store'), ['pengguna_id' => $pasien->id])->assertForbidden();
        $this->get(route('obat.edit', $obat))->assertForbidden();
        $this->patch(route('obat.selesai', $obat))->assertForbidden();
        $this->delete(route('obat.destroy', $obat))->assertForbidden();

        $this->assertTrue($obat->fresh()->aktif);
    }

    public function test_obat_cannot_be_assigned_to_a_nakes(): void
    {
        $nakes = User::factory()->nakes()->create();

        $this->actingAs($nakes)->post(route('obat.store'), [
            'pengguna_id' => $nakes->id,
            'nama_obat' => 'Amlodipine',
            'dosis' => '5 mg',
            'aturan_pakai' => 'Sesudah makan',
            'frekuensi' => '1 kali sehari',
            'waktu_minum' => 'Pagi',
            'tanggal_mulai' => '2026-11-27',
        ])->assertSessionHasErrors('pengguna_id');
    }
}
