@extends('modules.dashboard.layouts.app')

@section('title', 'Produk Penjualan')
@section('heading', 'Produk Penjualan')
@section('description', 'Atur produk, harga, dan stok yang tampil di etalase publik.')

@section('content')
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <div class="d-flex justify-content-between align-items-center gap-3 mb-3">
        <p class="text-secondary mb-0">Produk aktif dapat dipesan melalui etalase publik.</p>
        <a href="{{ route('owner.store.products.create') }}" class="btn btn-success"><i class="bi bi-plus-lg"></i> Tambah produk</a>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light"><tr><th>Produk</th><th>Jenis produksi</th><th>Harga</th><th>Stok</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td><strong>{{ $product->name }}</strong></td>
                            <td>{{ $product->productionType->nama }}</td>
                            <td>Rp{{ number_format((float) $product->unit_price, 0, ',', '.') }} / {{ $product->unit }}</td>
                            <td>{{ number_format((float) $product->stock_quantity, 2, ',', '.') }} {{ $product->unit }}</td>
                            <td><span class="badge {{ $product->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td><a class="btn btn-sm btn-outline-success" href="{{ route('owner.store.products.edit', $product) }}">Edit</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada produk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $products->links() }}</div>
@endsection
