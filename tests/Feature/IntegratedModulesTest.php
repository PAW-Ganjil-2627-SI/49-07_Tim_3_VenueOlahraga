<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IntegratedModulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_modul_terintegrasi_berjalan_normal(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@court90.com')->firstOrFail();
        $staff = User::where('email', 'staff@court90.com')->firstOrFail();

        // 1. Welcome page (guest)
        $this->get('/')->assertStatus(200);

        // 2. Web routes untuk Admin across all 4 modules
        $this->actingAs($admin)->get('/pelanggan')->assertStatus(200);
        $this->actingAs($admin)->get('/pelanggan/create')->assertStatus(200);
        $this->actingAs($admin)->get('/daftar-lapangan')->assertStatus(200);
        $this->actingAs($admin)->get('/lapangan/tambah')->assertStatus(200);
        $this->actingAs($admin)->get('/katalog')->assertStatus(200);
        $this->actingAs($admin)->get('/transaksi')->assertStatus(200);
        $this->actingAs($admin)->get('/coaches')->assertStatus(200);

        // 3. Web routes untuk Staff across all 4 modules
        $this->actingAs($staff)->get('/pelanggan')->assertStatus(200);
        $this->actingAs($staff)->get('/daftar-lapangan')->assertStatus(200);
        $this->actingAs($staff)->get('/katalog')->assertStatus(200);
        $this->actingAs($staff)->get('/transaksi')->assertStatus(200);
        $this->actingAs($staff)->get('/coaches')->assertStatus(200);

        // 4. API endpoints semua 4 modul
        $this->getJson('/api/pelanggan')->assertStatus(200);
        $this->getJson('/api/lapangan')->assertStatus(200);
        $this->getJson('/api/equipments')->assertStatus(200);
        $this->getJson('/api/coaches')->assertStatus(200);
    }
}
