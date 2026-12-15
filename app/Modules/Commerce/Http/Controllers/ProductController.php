<?php

namespace App\Modules\Commerce\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Commerce\Http\Requests\StoreProductRequest;
use App\Modules\Commerce\Http\Requests\UpdateProductRequest;
use App\Modules\Commerce\Models\Product;
use App\Modules\Identity\Models\User;
use App\Modules\Operations\Models\JenisProduksi;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    public function index(): View
    {
        $owner = $this->owner();
        $products = Product::query()
            ->where('client_id', $owner->client_id)
            ->with('productionType')
            ->latest()
            ->paginate(15);

        return view('modules.commerce.owner.products.index', compact('products'));
    }

    public function create(): View
    {
        $this->owner();

        return view('modules.commerce.owner.products.form', [
            'product' => null,
            'productionTypes' => JenisProduksi::query()->orderBy('nama')->get(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $owner = $this->owner();
        $data = $request->validated();
        $data['client_id'] = $owner->client_id;
        $data['is_active'] = $request->boolean('is_active');
        Product::query()->create($data);

        return redirect()->route('owner.store.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        $this->assertProductBelongsToOwner($product);

        return view('modules.commerce.owner.products.form', [
            'product' => $product,
            'productionTypes' => JenisProduksi::query()->orderBy('nama')->get(),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $owner = $this->owner();
        abort_unless((int) $product->client_id === (int) $owner->client_id, 404);
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $product->update($data);

        return redirect()->route('owner.store.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    private function owner(): User
    {
        $user = auth()->user();
        abort_unless($user instanceof User && $user->role === 'pemilik' && $user->client_id !== null, 403);

        return $user;
    }

    private function assertProductBelongsToOwner(Product $product): void
    {
        $owner = $this->owner();
        abort_unless((int) $product->client_id === (int) $owner->client_id, 404);
    }
}
