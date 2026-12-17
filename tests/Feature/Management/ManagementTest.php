<?php

use App\Modules\Identity\Models\Client;
use App\Modules\Identity\Models\User;
use App\Modules\Livestock\Models\JenisTernak;
use App\Modules\Livestock\Models\Kandang;
use App\Modules\Livestock\Models\Ternak;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('allows an admin to manage clients', function (): void {
    $admin = User::factory()->superadmin()->create();

    $this->actingAs($admin)
        ->post(route('admin.clients.store'), [
            'nama_peternakan' => 'Peternakan Maju',
            'alamat' => 'Jl. Desa',
            'no_telp' => '08123456789',
            'status' => 'aktif',
        ])
        ->assertRedirect(route('management.clients.index'));

    $this->assertDatabaseHas('clients', ['nama_peternakan' => 'Peternakan Maju']);
});

it('scopes owner data to the authenticated client', function (): void {
    $client = Client::factory()->create();
    $otherClient = Client::factory()->create();
    $owner = User::factory()->owner()->create(['client_id' => $client->id]);
    Kandang::create(['client_id' => $client->id, 'nama' => 'Kandang Saya', 'lokasi' => 'A', 'kapasitas' => 10, 'status' => 'aktif']);
    Kandang::create(['client_id' => $otherClient->id, 'nama' => 'Kandang Lain', 'lokasi' => 'B', 'kapasitas' => 10, 'status' => 'aktif']);

    $this->actingAs($owner)
        ->get(route('owner.kandang.index'))
        ->assertOk()
        ->assertSee('Kandang Saya')
        ->assertDontSee('Kandang Lain');
});

it('shows related livestock details and hides records from other farms', function (): void {
    $client = Client::factory()->create(['nama_peternakan' => 'Peternakan Saya']);
    $otherClient = Client::factory()->create(['nama_peternakan' => 'Peternakan Lain']);
    $owner = User::factory()->owner()->create(['client_id' => $client->id]);
    $species = JenisTernak::create(['nama' => 'Sapi Perah']);
    $ownBarn = Kandang::create([
        'client_id' => $client->id,
        'nama' => 'Kandang Saya',
        'lokasi' => 'Area A',
        'kapasitas' => 10,
        'status' => 'aktif',
    ]);
    $otherBarn = Kandang::create([
        'client_id' => $otherClient->id,
        'nama' => 'Kandang Lain',
        'lokasi' => 'Area B',
        'kapasitas' => 10,
        'status' => 'aktif',
    ]);
    $ownAnimal = Ternak::create([
        'client_id' => $client->id,
        'kode' => 'TRN-MILK-01',
        'jenis_ternak_id' => $species->id,
        'kandang_id' => $ownBarn->id,
        'jenis_kelamin' => 'betina',
        'tgl_lahir' => today()->subYear()->toDateString(),
        'status' => 'aktif',
    ]);
    $otherAnimal = Ternak::create([
        'client_id' => $otherClient->id,
        'kode' => 'TRN-MILK-02',
        'jenis_ternak_id' => $species->id,
        'kandang_id' => $otherBarn->id,
        'jenis_kelamin' => 'betina',
        'tgl_lahir' => today()->subYear()->toDateString(),
        'status' => 'aktif',
    ]);

    $this->actingAs($owner)
        ->get(route('owner.ternak.index'))
        ->assertOk()
        ->assertSee(route('management.ternak.show', $ownAnimal->id), false)
        ->assertDontSee(route('management.ternak.show', $otherAnimal->id), false);

    $this->get(route('management.ternak.show', $ownAnimal->id))
        ->assertOk()
        ->assertSee('Sapi Perah')
        ->assertSee('Kandang Saya')
        ->assertSee('Peternakan Saya');

    $this->get(route('management.ternak.show', $otherAnimal->id))
        ->assertNotFound();
});

it('does not expose a user password on the detail page', function (): void {
    $admin = User::factory()->superadmin()->create();
    $target = User::factory()->create(['password' => 'sensitive-test-password']);

    $this->actingAs($admin)
        ->get(route('management.users.show', $target->id))
        ->assertOk()
        ->assertSee($target->nama)
        ->assertDontSee($target->password)
        ->assertDontSee('Password');
});

it('denies owners access to user details', function (): void {
    $client = Client::factory()->create();
    $owner = User::factory()->owner()->create(['client_id' => $client->id]);
    $target = User::factory()->create();

    $this->actingAs($owner)
        ->get(route('management.users.show', $target->id))
        ->assertForbidden();
});

it('keeps the related sidebar link active on a management form', function (): void {
    $client = Client::factory()->create();
    $owner = User::factory()->owner()->create(['client_id' => $client->id]);

    $this->actingAs($owner)
        ->get(route('management.kandang.create'))
        ->assertOk()
        ->assertSee('class="dashboard-nav-link active"', false)
        ->assertSee('aria-current="page"', false);
});

it('keeps reports read only', function (): void {
    $admin = User::factory()->superadmin()->create();

    $this->actingAs($admin)
        ->get(route('management.reports'))
        ->assertOk()
        ->assertSee('read-only');
});
