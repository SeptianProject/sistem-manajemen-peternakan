@extends('modules.commerce.storefront.layout')

@section('title', 'Produk Hasil Peternakan')

@section('content')
    <div class="row align-items-end mb-4 g-3">
        <div class="col">
            <p class="text-success fw-semibold text-uppercase small mb-2">Dari peternakan lokal</p>
            <h1 class="display-6 fw-bold mb-2">Produk hasil peternakan</h1>
            <p class="text-secondary mb-0">Pilih produk segar dari peternakan dan lakukan checkout dengan pembayaran simulasi.</p>
        </div>
    </div>

    <div class="row g-4">
        @forelse ($products as $product)
            <div class="col-sm-6 col-lg-4">
                <article class="card h-100 border-0 shadow-sm">
                    <div class="card-body d-flex flex-column">
                        <span class="badge text-bg-success-subtle text-success align-self-start mb-3">{{ $product->productionType->nama }}</span>
                        <h2 class="h5 fw-bold">{{ $product->name }}</h2>
                        <p class="small text-secondary mb-2">{{ $product->client->nama_peternakan }}</p>
                        <p class="text-secondary flex-grow-1">{{ $product->description ?: 'Produk hasil peternakan berkualitas.' }}</p>
                        <p class="mb-3"><strong class="fs-5">Rp{{ number_format((float) $product->unit_price, 0, ',', '.') }}</strong> <span class="text-secondary">/ {{ $product->unit }}</span></p>
                        <p class="small text-secondary">Stok tersedia: {{ number_format((float) $product->stock_quantity, 2, ',', '.') }} {{ $product->unit }}</p>
                        <form method="post" action="{{ route('store.cart.items.store') }}" class="d-flex gap-2">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <label class="visually-hidden" for="quantity-{{ $product->id }}">Jumlah {{ $product->name }}</label>
                            <input class="form-control" id="quantity-{{ $product->id }}" type="number" name="quantity" min="0.01" step="0.01" max="{{ $product->stock_quantity }}" value="{{ min(1, (float) $product->stock_quantity) }}" required>
                            <button class="btn btn-success text-nowrap" type="submit"><i class="bi bi-bag-plus"></i> Tambah</button>
                        </form>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-basket3 fs-1 text-secondary"></i>
                        <h2 class="h5 mt-3">Belum ada produk tersedia</h2>
                        <p class="text-secondary mb-0">Silakan kembali lagi nanti.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $products->links() }}</div>
    <p class="small text-secondary mt-4"><i class="bi bi-info-circle"></i> Pembayaran pada situs ini hanya simulasi dan tidak memproses uang sungguhan.</p>
@endsection
