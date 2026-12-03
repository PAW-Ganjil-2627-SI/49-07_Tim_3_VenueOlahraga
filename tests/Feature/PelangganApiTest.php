<?php

namespace Tests\Feature;

use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PelangganApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_tahap_1_2_dan_3_rest_api_pelanggan(): void
    {
        // Setup user admin (role_penuh) dan staff (role_terbatas)
        User::create([
            'name'     => 'Admin Court 90',
            'email'    => 'admin@court90.com',
            'password' => Hash::make('password123'),
            'role'     => 'admin',
        ]);

        User::create([
            'name'     => 'Staff Court 90',
            'email'    => 'staff@court90.com',
            'password' => Hash::make('password123'),
            'role'     => 'staff',
        ]);

        // 1. POST /api/pelanggan tanpa token -> 201
        $resPost = $this->postJson('/api/pelanggan', [
            'nama'     => 'Budi Santoso',
            'kategoti' => 'Gold',
            'kontak'   => '081234567801',
        ]);
        $resPost->assertStatus(201)
                ->assertJsonPath('data.id', 'MBR-GLD-001');

        // 2. GET /api/pelanggan tanpa token -> 200
        $this->getJson('/api/pelanggan')
             ->assertStatus(200)
             ->assertJsonCount(1, 'data');

        // 3. GET /api/pelanggan/{id} tanpa token -> 200
        $this->getJson('/api/pelanggan/MBR-GLD-001')
             ->assertStatus(200)
             ->assertJsonPath('data.nama', 'Budi Santoso');

        // 4. PUT & DELETE tanpa token -> 401
        $this->putJson('/api/pelanggan/MBR-GLD-001', [
            'nama'     => 'Budi Update',
            'kategoti' => 'Silver',
            'kontak'   => '081234567899',
        ])->assertStatus(401);

        $this->deleteJson('/api/pelanggan/MBR-GLD-001')
             ->assertStatus(401);

        // 5. Login salah -> 401
        $this->postJson('/api/login', [
            'username' => 'staff@court90.com',
            'password' => 'salah123',
        ])->assertStatus(401);

        // 6. Login sebagai staff (role_terbatas)
        $loginStaff = $this->postJson('/api/login', [
            'username' => 'staff@court90.com',
            'password' => 'password123',
        ]);
        $loginStaff->assertStatus(200)->assertJsonStructure(['token']);
        $staffToken = $loginStaff->json('token');

        // Staff PUT -> 200
        $this->withHeader('Authorization', 'Bearer ' . $staffToken)
             ->putJson('/api/pelanggan/MBR-GLD-001', [
                 'nama'     => 'Budi Updated By Staff',
                 'kategoti' => 'Silver',
                 'kontak'   => '081234567899',
             ])->assertStatus(200)
             ->assertJsonPath('data.nama', 'Budi Updated By Staff');

        // Staff DELETE -> 403 (Tahap 3: staff tidak boleh menghapus)
        $this->withHeader('Authorization', 'Bearer ' . $staffToken)
             ->deleteJson('/api/pelanggan/MBR-GLD-001')
             ->assertStatus(403);

        // 7. Login sebagai admin (role_penuh)
        $loginAdmin = $this->postJson('/api/login', [
            'username' => 'admin@court90.com',
            'password' => 'password123',
        ]);
        $loginAdmin->assertStatus(200)->assertJsonStructure(['token']);
        $adminToken = $loginAdmin->json('token');

        // Admin PUT -> 200
        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
             ->putJson('/api/pelanggan/MBR-GLD-001', [
                 'nama'     => 'Budi Updated By Admin',
                 'kategoti' => 'Gold',
                 'kontak'   => '081234567800',
             ])->assertStatus(200);

        // Admin DELETE -> 204
        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
             ->deleteJson('/api/pelanggan/MBR-GLD-001')
             ->assertStatus(204);

        // 8. Logout -> 204
        $this->withHeader('Authorization', 'Bearer ' . $adminToken)
             ->postJson('/api/logout')
             ->assertStatus(204);
    }
}
