<?php

use App\Modules\Identity\Models\Client;
use App\Modules\Operations\Models\Jabatan;
use App\Modules\Livestock\Models\JenisTernak;
use App\Modules\Livestock\Models\Kandang;
use App\Modules\Operations\Models\Petugas;
use App\Modules\Livestock\Models\Ternak;
use App\Modules\Operations\Models\Tindakan;
use App\Modules\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('provides authenticated CRUD endpoints for shared lookup tables', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user, 'sanctum')
        ->postJson('/api/v1/jenis-ternak', [
            'nama' => 'Sapi',
            'suhu_min' => 37.5,
            'suhu_max' => 40,
        ])
        ->assertCreated()
        ->assertJsonPath('data.nama', 'Sapi');

    $jabatanResponse = $this->postJson('/api/v1/jabatan', ['nama' => 'Dokter Hewan'])
        ->assertCreated()
        ->assertJsonPath('data.nama', 'Dokter Hewan');

    $jabatanId = $jabatanResponse->json('data.id');

    $this->patchJson("/api/v1/jabatan/{$jabatanId}", ['nama' => 'Paramedis'])
        ->assertOk()
        ->assertJsonPath('data.nama', 'Paramedis');

    $this->postJson('/api/v1/tindakan', ['nama' => 'Vaksinasi'])
        ->assertCreated()
        ->assertJsonPath('data.nama', 'Vaksinasi');

    $this->assertDatabaseHas('jabatan', ['id' => $jabatanId, 'nama' => 'Paramedis']);
    $this->assertDatabaseHas('tindakan', ['nama' => 'Vaksinasi']);
});

it('scopes barn and livestock APIs to the authenticated client', function (): void {
    $client = Client::factory()->create();
    $otherClient = Client::factory()->create();
    $user = User::factory()->create(['client_id' => $client->id]);
    $otherKandang = Kandang::create([
        'client_id' => $otherClient->id,
        'nama' => 'Kandang Tetangga',
        'lokasi' => 'Area B',
        'kapasitas' => 10,
    ]);

    $this->actingAs($user, 'sanctum')
        ->postJson('/api/v1/kandang', [
            'client_id' => $otherClient->id,
            'nama' => 'Kandang Saya',
            'lokasi' => 'Area A',
            'kapasitas' => 12,
        ])
        ->assertCreated()
        ->assertJsonPath('data.client_id', $client->id)
        ->assertJsonPath('data.status', 'aktif');

    $this->getJson('/api/v1/kandang')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.nama', 'Kandang Saya');

    $this->getJson("/api/v1/kandang/{$otherKandang->id}")
        ->assertNotFound();

    $kandang = Kandang::query()->where('client_id', $client->id)->firstOrFail();
    $jenisTernak = JenisTernak::create(['nama' => 'Domba']);

    $this->postJson('/api/v1/ternak', [
        'client_id' => $otherClient->id,
        'kode' => 'DOMBA-001',
        'jenis_ternak_id' => $jenisTernak->id,
        'kandang_id' => $kandang->id,
        'jenis_kelamin' => 'betina',
        'tgl_lahir' => '2025-01-01',
    ])
        ->assertCreated()
        ->assertJsonPath('data.client_id', $client->id)
        ->assertJsonPath('data.status', 'aktif');

    $this->assertDatabaseHas('ternak', [
        'client_id' => $client->id,
        'kode' => 'DOMBA-001',
    ]);

    $this->deleteJson("/api/v1/jenis-ternak/{$jenisTernak->id}")
        ->assertStatus(409);
});

it('creates tenant-owned staff and health records from migration fields', function (): void {
    $client = Client::factory()->create();
    $user = User::factory()->create(['client_id' => $client->id]);
    $staffUser = User::factory()->create([
        'client_id' => $client->id,
        'role' => 'petugas',
    ]);
    $jabatan = Jabatan::create(['nama' => 'Tenaga Medis']);
    $kandang = Kandang::create([
        'client_id' => $client->id,
        'nama' => 'Kandang Sehat',
        'lokasi' => 'Area A',
        'kapasitas' => 10,
    ]);
    $jenisTernak = JenisTernak::create(['nama' => 'Ayam']);
    $ternak = Ternak::create([
        'client_id' => $client->id,
        'kode' => 'AYAM-001',
        'jenis_ternak_id' => $jenisTernak->id,
        'kandang_id' => $kandang->id,
        'jenis_kelamin' => 'betina',
        'tgl_lahir' => '2025-01-01',
    ]);

    $this->actingAs($user, 'sanctum')
        ->postJson('/api/v1/petugas', [
            'user_id' => $staffUser->id,
            'jabatan_id' => $jabatan->id,
        ])
        ->assertCreated()
        ->assertJsonPath('data.client_id', $client->id);

    $petugas = Petugas::query()->firstOrFail();
    $tindakan = Tindakan::create(['nama' => 'Pemeriksaan rutin']);

    $this->postJson('/api/v1/kesehatan', [
        'ternak_id' => $ternak->id,
        'petugas_id' => $petugas->id,
        'tindakan_id' => $tindakan->id,
        'tgl_pemeriksaan' => '2026-12-01',
        'berat_badan' => 2.5,
        'suhu_badan' => 38.2,
        'diagnosa' => 'Kondisi sehat',
    ])
        ->assertCreated()
        ->assertJsonPath('data.client_id', $client->id)
        ->assertJsonPath('data.diagnosa', 'Kondisi sehat');

    $this->assertDatabaseHas('kesehatan', [
        'client_id' => $client->id,
        'ternak_id' => $ternak->id,
        'petugas_id' => $petugas->id,
    ]);
});

it('restricts client management endpoints to admins', function (): void {
    $owner = User::factory()->create(['client_id' => Client::factory()->create()->id]);

    $this->actingAs($owner, 'sanctum')
        ->postJson('/api/v1/clients', [
            'nama_peternakan' => 'Peternakan Baru',
            'alamat' => 'Desa Makmur',
            'no_telp' => '08123456789',
        ])
        ->assertForbidden();

    $admin = User::factory()->superadmin()->create();

    $this->actingAs($admin, 'sanctum')
        ->postJson('/api/v1/clients', [
            'nama_peternakan' => 'Peternakan Baru',
            'alamat' => 'Desa Makmur',
            'no_telp' => '08123456789',
        ])
        ->assertCreated()
        ->assertJsonPath('data.nama_peternakan', 'Peternakan Baru')
        ->assertJsonPath('data.status', 'menunggu');

    $this->deleteJson("/api/v1/clients/{$owner->client_id}")
        ->assertStatus(409);

    $this->assertDatabaseHas('clients', [
        'nama_peternakan' => 'Peternakan Baru',
        'status' => 'menunggu',
    ]);
});
