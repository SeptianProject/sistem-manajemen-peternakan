<?php

use App\Modules\Commerce\Models\Order;
use App\Modules\Commerce\Models\Payment;
use App\Modules\Commerce\Models\Product;
use App\Modules\Identity\Models\Client;
use App\Modules\Identity\Models\User;
use App\Modules\Operations\Models\JenisProduksi;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lists only active products with available stock in the public store', function (): void {
    $client = Client::factory()->create();
    $productionType = JenisProduksi::create(['nama' => 'Susu', 'satuan' => 'liter']);
    Product::create([
        'client_id' => $client->id,
        'jenis_produksi_id' => $productionType->id,
        'name' => 'Susu Segar',
        'unit_price' => 12000,
        'stock_quantity' => 8,
        'unit' => 'liter',
        'is_active' => true,
    ]);
    Product::create([
        'client_id' => $client->id,
        'jenis_produksi_id' => $productionType->id,
        'name' => 'Produk Nonaktif',
        'unit_price' => 10000,
        'stock_quantity' => 8,
        'unit' => 'liter',
        'is_active' => false,
    ]);
    Product::create([
        'client_id' => $client->id,
        'jenis_produksi_id' => $productionType->id,
        'name' => 'Stok Habis',
        'unit_price' => 10000,
        'stock_quantity' => 0,
        'unit' => 'liter',
        'is_active' => true,
    ]);

    $this->get(route('store.index'))
        ->assertOk()
        ->assertSee('Susu Segar')
        ->assertDontSee('Produk Nonaktif')
        ->assertDontSee('Stok Habis');
});

it('deducts stock and records a successful simulated guest payment', function (): void {
    $client = Client::factory()->create();
    $productionType = JenisProduksi::create(['nama' => 'Telur', 'satuan' => 'butir']);
    $product = Product::create([
        'client_id' => $client->id,
        'jenis_produksi_id' => $productionType->id,
        'name' => 'Telur Ayam',
        'unit_price' => 500,
        'stock_quantity' => 10,
        'unit' => 'butir',
        'is_active' => true,
    ]);

    $this->post(route('store.cart.items.store'), [
        'product_id' => $product->id,
        'quantity' => 2,
    ])->assertSessionHasNoErrors();

    $checkout = $this->get(route('store.checkout'))->assertOk();

    $this->post(route('store.checkout.store'), [
        'checkout_token' => $checkout->viewData('checkoutToken'),
        'buyer_name' => 'Pembeli Umum',
        'buyer_phone' => '08123456789',
        'delivery_address' => 'Jl. Desa No. 1',
        'payment_method' => 'qris',
        'simulation_outcome' => 'success',
    ])->assertRedirect();

    $order = Order::query()->with('payment')->sole();

    expect($order->status)->toBe('paid')
        ->and($order->payment->status)->toBe('succeeded')
        ->and($order->payment->simulated)->toBeTrue()
        ->and((float) $product->fresh()->stock_quantity)->toBe(8.0);

    $this->get(route('store.receipt', $order->order_number))
        ->assertOk()
        ->assertSee('Simulasi pembayaran berhasil');

    $this->assertDatabaseHas('order_items', [
        'order_id' => $order->id,
        'product_id' => $product->id,
        'product_name' => 'Telur Ayam',
    ]);
});

it('keeps stock unchanged after a failed simulated payment', function (): void {
    $client = Client::factory()->create();
    $productionType = JenisProduksi::create(['nama' => 'Susu', 'satuan' => 'liter']);
    $product = Product::create([
        'client_id' => $client->id,
        'jenis_produksi_id' => $productionType->id,
        'name' => 'Susu Sapi',
        'unit_price' => 15000,
        'stock_quantity' => 4,
        'unit' => 'liter',
        'is_active' => true,
    ]);

    $this->post(route('store.cart.items.store'), [
        'product_id' => $product->id,
        'quantity' => 1,
    ])->assertSessionHasNoErrors();
    $checkout = $this->get(route('store.checkout'))->assertOk();

    $this->post(route('store.checkout.store'), [
        'checkout_token' => $checkout->viewData('checkoutToken'),
        'buyer_name' => 'Pembeli Demo',
        'buyer_phone' => '08123456780',
        'delivery_address' => 'Jl. Pasar No. 2',
        'payment_method' => 'bank_transfer',
        'simulation_outcome' => 'failed',
    ])->assertRedirect();

    $order = Order::query()->with('payment')->sole();

    expect($order->status)->toBe('payment_failed')
        ->and($order->payment->status)->toBe('failed')
        ->and((float) $product->fresh()->stock_quantity)->toBe(4.0);
});

it('rejects checkout when inventory changed after items were added to the cart', function (): void {
    $client = Client::factory()->create();
    $productionType = JenisProduksi::create(['nama' => 'Telur', 'satuan' => 'butir']);
    $product = Product::create([
        'client_id' => $client->id,
        'jenis_produksi_id' => $productionType->id,
        'name' => 'Telur Stok Terbatas',
        'unit_price' => 500,
        'stock_quantity' => 5,
        'unit' => 'butir',
        'is_active' => true,
    ]);

    $this->post(route('store.cart.items.store'), [
        'product_id' => $product->id,
        'quantity' => 3,
    ])->assertSessionHasNoErrors();
    $checkout = $this->get(route('store.checkout'))->assertOk();
    $product->update(['stock_quantity' => 2]);

    $this->from(route('store.checkout'))
        ->post(route('store.checkout.store'), [
            'checkout_token' => $checkout->viewData('checkoutToken'),
            'buyer_name' => 'Pembeli Demo',
            'buyer_phone' => '08123456780',
            'delivery_address' => 'Jl. Pasar No. 2',
            'payment_method' => 'bank_transfer',
            'simulation_outcome' => 'success',
        ])
        ->assertRedirect(route('store.checkout'))
        ->assertSessionHasErrors('cart');

    $this->assertDatabaseCount('orders', 0);
    expect((float) $product->fresh()->stock_quantity)->toBe(2.0);
});

it('prevents duplicate checkout submissions from deducting stock twice', function (): void {
    $client = Client::factory()->create();
    $productionType = JenisProduksi::create(['nama' => 'Susu', 'satuan' => 'liter']);
    $product = Product::create([
        'client_id' => $client->id,
        'jenis_produksi_id' => $productionType->id,
        'name' => 'Susu Idempoten',
        'unit_price' => 10000,
        'stock_quantity' => 6,
        'unit' => 'liter',
        'is_active' => true,
    ]);
    $this->post(route('store.cart.items.store'), [
        'product_id' => $product->id,
        'quantity' => 2,
    ]);
    $checkout = $this->get(route('store.checkout'))->assertOk();
    $payload = [
        'checkout_token' => $checkout->viewData('checkoutToken'),
        'buyer_name' => 'Pembeli Demo',
        'buyer_phone' => '08123456780',
        'delivery_address' => 'Jl. Pasar No. 3',
        'payment_method' => 'e_wallet',
        'simulation_outcome' => 'success',
    ];

    $this->post(route('store.checkout.store'), $payload)->assertRedirect();
    $this->post(route('store.checkout.store'), $payload)->assertRedirect();

    $this->assertDatabaseCount('orders', 1);
    expect((float) $product->fresh()->stock_quantity)->toBe(4.0);
});

it('keeps products from different farms out of the same cart', function (): void {
    $productionType = JenisProduksi::create(['nama' => 'Telur', 'satuan' => 'butir']);
    $firstProduct = Product::create([
        'client_id' => Client::factory()->create()->id,
        'jenis_produksi_id' => $productionType->id,
        'name' => 'Telur Farm A',
        'unit_price' => 500,
        'stock_quantity' => 10,
        'unit' => 'butir',
        'is_active' => true,
    ]);
    $secondProduct = Product::create([
        'client_id' => Client::factory()->create()->id,
        'jenis_produksi_id' => $productionType->id,
        'name' => 'Telur Farm B',
        'unit_price' => 500,
        'stock_quantity' => 10,
        'unit' => 'butir',
        'is_active' => true,
    ]);
    $this->post(route('store.cart.items.store'), [
        'product_id' => $firstProduct->id,
        'quantity' => 1,
    ])->assertSessionHasNoErrors();

    $this->post(route('store.cart.items.store'), [
        'product_id' => $secondProduct->id,
        'quantity' => 1,
    ])->assertSessionHasErrors('cart');

    expect(session('commerce_cart.items'))->toHaveKey($firstProduct->id)
        ->and(session('commerce_cart.items'))->not->toHaveKey($secondProduct->id);
});

it('registers a pengepul account and opens its buyer dashboard', function (): void {
    $this->get(route('register.aggregator'))
        ->assertOk()
        ->assertSee('Daftar Akun Pengepul');

    $this->post(route('register.aggregator.store'), [
        'nama' => 'Pengepul Sejahtera',
        'no_telp' => '08123456789',
        'username' => 'pengepulbaru',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertRedirect(route('dashboard'));

    $buyer = User::query()->where('username', 'pengepulbaru')->sole();

    expect($buyer->role)->toBe('pengepul')
        ->and($buyer->client_id)->toBeNull();

    $this->actingAs($buyer)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Dashboard Pengepul')
        ->assertSee('Etalase Produk');
});

it('scopes owner product management to the authenticated farm', function (): void {
    $ownerClient = Client::factory()->create();
    $otherClient = Client::factory()->create();
    $owner = User::factory()->owner()->create(['client_id' => $ownerClient->id]);
    $productionType = JenisProduksi::create(['nama' => 'Susu', 'satuan' => 'liter']);
    $otherProduct = Product::create([
        'client_id' => $otherClient->id,
        'jenis_produksi_id' => $productionType->id,
        'name' => 'Produk Peternakan Lain',
        'unit_price' => 10000,
        'stock_quantity' => 5,
        'unit' => 'liter',
        'is_active' => true,
    ]);

    $this->actingAs($owner)
        ->get(route('owner.store.products.edit', $otherProduct))
        ->assertNotFound();

    $this->actingAs(User::factory()->aggregator()->create())
        ->get(route('owner.store.products.index'))
        ->assertForbidden();
});

it('creates products for the signed-in owners farm only', function (): void {
    $ownerClient = Client::factory()->create();
    $otherClient = Client::factory()->create();
    $owner = User::factory()->owner()->create(['client_id' => $ownerClient->id]);
    $productionType = JenisProduksi::create(['nama' => 'Telur', 'satuan' => 'butir']);

    $this->actingAs($owner)
        ->post(route('owner.store.products.store'), [
            'client_id' => $otherClient->id,
            'jenis_produksi_id' => $productionType->id,
            'name' => 'Telur Premium',
            'unit_price' => 750,
            'stock_quantity' => 40,
            'unit' => 'butir',
            'is_active' => true,
        ])
        ->assertRedirect(route('owner.store.products.index'));

    $product = Product::query()->where('name', 'Telur Premium')->sole();

    expect($product->client_id)->toBe($ownerClient->id)
        ->and($product->is_active)->toBeTrue();
});

it('renders owner product and order management pages', function (): void {
    $owner = User::factory()->owner()->create([
        'client_id' => Client::factory()->create()->id,
    ]);

    $this->actingAs($owner)
        ->get(route('owner.store.products.index'))
        ->assertOk()
        ->assertSee('Produk Penjualan');

    $this->get(route('owner.store.products.create'))
        ->assertOk()
        ->assertSee('Tambah Produk');

    $this->get(route('owner.store.orders.index'))
        ->assertOk()
        ->assertSee('Pesanan Penjualan');
});

it('allows owners to progress paid orders through distribution in sequence', function (): void {
    $client = Client::factory()->create();
    $owner = User::factory()->owner()->create(['client_id' => $client->id]);
    $order = Order::create([
        'order_number' => 'ORD-TEST-ORDER-0002',
        'checkout_token' => '00000000-0000-4000-8000-000000000002',
        'client_id' => $client->id,
        'buyer_name' => 'Pembeli Demo',
        'buyer_phone' => '08123456780',
        'delivery_address' => 'Jl. Distribusi',
        'subtotal' => 1000,
        'total' => 1000,
        'status' => 'paid',
    ]);
    Payment::create([
        'order_id' => $order->id,
        'method' => 'qris',
        'status' => 'succeeded',
        'reference' => 'SIM-TEST-REF-0002',
        'amount' => 1000,
        'simulated' => true,
        'completed_at' => now(),
    ]);

    $this->actingAs($owner)
        ->patch(route('owner.store.orders.status', $order), ['status' => 'processing'])
        ->assertRedirect(route('owner.store.orders.show', $order));

    expect($order->fresh()->status)->toBe('processing');

    $this->get(route('owner.store.orders.show', $order))
        ->assertOk()
        ->assertSee('SIM-TEST-REF-0002');

    $this->patch(route('owner.store.orders.status', $order), ['status' => 'completed'])
        ->assertSessionHasErrors('status');

    expect($order->fresh()->status)->toBe('processing');
});

it('does not allow a buyer to view another buyer order', function (): void {
    $client = Client::factory()->create();
    $owner = User::factory()->aggregator()->create();
    $otherBuyer = User::factory()->aggregator()->create();
    $order = Order::create([
        'order_number' => 'ORD-TEST-ORDER-0001',
        'checkout_token' => '00000000-0000-4000-8000-000000000001',
        'client_id' => $client->id,
        'buyer_user_id' => $otherBuyer->id,
        'buyer_name' => $otherBuyer->nama,
        'buyer_phone' => '08123456780',
        'delivery_address' => 'Jl. Contoh',
        'subtotal' => 1000,
        'total' => 1000,
        'status' => 'paid',
    ]);
    Payment::create([
        'order_id' => $order->id,
        'method' => 'qris',
        'status' => 'succeeded',
        'reference' => 'SIM-TEST-REF-0001',
        'amount' => 1000,
        'simulated' => true,
        'completed_at' => now(),
    ]);

    $this->actingAs($owner)
        ->get(route('buyer.orders.show', $order))
        ->assertNotFound();
});
