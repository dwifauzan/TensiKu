<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_fills_every_feature_with_dummy_data(): void
    {
        $this->seed();

        $pengguna = User::where('email', 'test@example.com')->firstOrFail();

        $this->assertCount(20, $pengguna->pengukuran);
        $this->assertNotContains(null, $pengguna->pengukuran->pluck('status'));
        $this->assertCount(3, $pengguna->obat);
        $this->assertDatabaseCount('tips', 6);
        $this->assertDatabaseCount('pengukuran', 40);
        $this->assertDatabaseCount('obat', 6);
    }
}
