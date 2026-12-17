<?php

use App\Modules\Operations\Models\JenisProduksi;
use App\Modules\Identity\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('creates, updates, and deletes a production type', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user, 'sanctum')
        ->postJson('/api/v1/jenis-produksi', [
            'nama' => 'Susu',
            'satuan' => 'liter',
        ])
        ->assertCreated()
        ->assertJsonPath('data.nama', 'Susu')
        ->assertJsonPath('data.satuan', 'liter');

    $jenisProduksi = JenisProduksi::query()->firstOrFail();

    $this->assertDatabaseHas('jenis_produksi', [
        'id' => $jenisProduksi->id,
        'nama' => 'Susu',
    ]);

    $this->patchJson("/api/v1/jenis-produksi/{$jenisProduksi->id}", [
        'nama' => 'Susu Segar',
    ])
        ->assertOk()
        ->assertJsonPath('data.nama', 'Susu Segar')
        ->assertJsonPath('data.satuan', 'liter');

    $this->assertDatabaseHas('jenis_produksi', [
        'id' => $jenisProduksi->id,
        'nama' => 'Susu Segar',
    ]);

    $this->deleteJson("/api/v1/jenis-produksi/{$jenisProduksi->id}")
        ->assertNoContent();

    $this->assertDatabaseMissing('jenis_produksi', ['id' => $jenisProduksi->id]);
});

it('rejects duplicate production type names', function (): void {
    $user = User::factory()->create();
    JenisProduksi::create(['nama' => 'Susu', 'satuan' => 'liter']);

    $this->actingAs($user, 'sanctum')
        ->postJson('/api/v1/jenis-produksi', [
            'nama' => 'Susu',
            'satuan' => 'botol',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('nama');
});
