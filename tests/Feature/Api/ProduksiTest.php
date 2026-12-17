<?php

use App\Modules\Identity\Models\Client;
use App\Modules\Operations\Models\JenisProduksi;
use App\Modules\Livestock\Models\JenisTernak;
use App\Modules\Livestock\Models\Kandang;
use App\Modules\Operations\Models\ProductionRecord;
use App\Modules\Livestock\Models\Ternak;
use App\Modules\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('requires authentication to access production endpoints', function (): void {
    $this->getJson('/api/v1/produksi')
        ->assertUnauthorized();
});

it('creates production for the authenticated tenant using migration fields', function (): void {
    $client = Client::factory()->create();
    $user = User::factory()->create(['client_id' => $client->id]);
    $kandang = Kandang::create([
        'client_id' => $client->id,
        'nama' => 'Kandang A',
        'lokasi' => 'Area A',
        'kapasitas' => 20,
    ]);
    $jenisTernak = JenisTernak::create(['nama' => 'Sapi']);
    $ternak = Ternak::create([
        'client_id' => $client->id,
        'kode' => 'SAPI-001',
        'jenis_ternak_id' => $jenisTernak->id,
        'kandang_id' => $kandang->id,
        'jenis_kelamin' => 'betina',
        'tgl_lahir' => '2024-01-01',
    ]);
    $jenisProduksi = JenisProduksi::create([
        'nama' => 'Susu',
        'satuan' => 'liter',
    ]);

    $this->actingAs($user, 'sanctum')
        ->postJson('/api/v1/produksi', [
            'ternak_id' => $ternak->id,
            'jenis_produksi_id' => $jenisProduksi->id,
            'kandang_id' => $kandang->id,
            'tgl_produksi' => '2026-12-01',
            'jumlah' => 12.5,
        ])
        ->assertCreated()
        ->assertJsonPath('data.client_id', $client->id)
        ->assertJsonPath('data.ternak_id', $ternak->id)
        ->assertJsonPath('data.jenis_produksi_id', $jenisProduksi->id)
        ->assertJsonPath('data.tgl_produksi', '2026-12-01');

    $this->assertDatabaseHas('produksi', [
        'client_id' => $client->id,
        'ternak_id' => $ternak->id,
        'jumlah' => 12.5,
    ]);
});

it('rejects production references belonging to another tenant', function (): void {
    $client = Client::factory()->create();
    $otherClient = Client::factory()->create();
    $user = User::factory()->create(['client_id' => $client->id]);
    $kandang = Kandang::create([
        'client_id' => $otherClient->id,
        'nama' => 'Kandang Lain',
        'lokasi' => 'Area B',
        'kapasitas' => 10,
    ]);
    $jenisTernak = JenisTernak::create(['nama' => 'Kambing']);
    $ternak = Ternak::create([
        'client_id' => $otherClient->id,
        'kode' => 'KAMBING-001',
        'jenis_ternak_id' => $jenisTernak->id,
        'kandang_id' => $kandang->id,
        'jenis_kelamin' => 'jantan',
        'tgl_lahir' => '2024-01-01',
    ]);
    $jenisProduksi = JenisProduksi::create([
        'nama' => 'Wol',
        'satuan' => 'kg',
    ]);

    $this->actingAs($user, 'sanctum')
        ->postJson('/api/v1/produksi', [
            'ternak_id' => $ternak->id,
            'jenis_produksi_id' => $jenisProduksi->id,
            'kandang_id' => $kandang->id,
            'tgl_produksi' => '2026-12-01',
            'jumlah' => 2,
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['ternak_id', 'kandang_id']);

    $this->assertDatabaseCount('produksi', 0);
});

it('hides another tenant production record and allows its owner to update and delete it', function (): void {
    $client = Client::factory()->create();
    $otherClient = Client::factory()->create();
    $user = User::factory()->create(['client_id' => $client->id]);
    $otherUser = User::factory()->create(['client_id' => $otherClient->id]);
    $kandang = Kandang::create([
        'client_id' => $otherClient->id,
        'nama' => 'Kandang C',
        'lokasi' => 'Area C',
        'kapasitas' => 10,
    ]);
    $jenisTernak = JenisTernak::create(['nama' => 'Kerbau']);
    $ternak = Ternak::create([
        'client_id' => $otherClient->id,
        'kode' => 'KERBAU-001',
        'jenis_ternak_id' => $jenisTernak->id,
        'kandang_id' => $kandang->id,
        'jenis_kelamin' => 'betina',
        'tgl_lahir' => '2024-01-01',
    ]);
    $jenisProduksi = JenisProduksi::create([
        'nama' => 'Daging',
        'satuan' => 'kg',
    ]);
    $produksi = ProductionRecord::create([
        'client_id' => $otherClient->id,
        'ternak_id' => $ternak->id,
        'jenis_produksi_id' => $jenisProduksi->id,
        'kandang_id' => $kandang->id,
        'tgl_produksi' => '2026-12-01',
        'jumlah' => 40,
    ]);

    $this->actingAs($user, 'sanctum')
        ->getJson("/api/v1/produksi/{$produksi->id}")
        ->assertNotFound();

    $this->actingAs($otherUser, 'sanctum')
        ->patchJson("/api/v1/produksi/{$produksi->id}", ['jumlah' => 45])
        ->assertOk()
        ->assertJsonPath('data.jumlah', 45);

    $this->deleteJson("/api/v1/produksi/{$produksi->id}")
        ->assertNoContent();

    $this->assertDatabaseMissing('produksi', ['id' => $produksi->id]);
});
