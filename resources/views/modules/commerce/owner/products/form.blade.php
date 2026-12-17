@extends('modules.dashboard.layouts.app')

@section('title', $product ? 'Edit Produk' : 'Tambah Produk')
@section('heading', $product ? 'Edit Produk' : 'Tambah Produk')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    <form method="post" action="{{ $product ? route('owner.store.products.update', $product) : route('owner.store.products.store') }}" class="card border-0 shadow-sm">
        @csrf
        @if ($product) @method('put') @endif
        <div class="card-body p-4">
            <div class="mb-3">
                <label class="form-label" for="name">Nama produk</label>
                <input class="form-control" id="name" name="name" maxlength="100" value="{{ old('name', $product?->name) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="jenis_produksi_id">Kategori hasil produksi</label>
                <select class="form-select" id="jenis_produksi_id" name="jenis_produksi_id" required>
                    <option value="">Pilih kategori</option>
                    @foreach ($productionTypes as $type)
                        <option value="{{ $type->id }}" @selected((string) old('jenis_produksi_id', $product?->jenis_produksi_id) === (string) $type->id)>{{ $type->nama }} ({{ $type->satuan }})</option>
                    @endforeach
                </select>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label" for="unit_price">Harga per unit (Rp)</label>
                    <input class="form-control" id="unit_price" name="unit_price" type="number" min="0.01" step="0.01" value="{{ old('unit_price', $product?->unit_price) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="stock_quantity">Stok awal / tersedia</label>
                    <input class="form-control" id="stock_quantity" name="stock_quantity" type="number" min="0" step="0.01" value="{{ old('stock_quantity', $product?->stock_quantity ?? 0) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="unit">Satuan jual</label>
                    <input class="form-control" id="unit" name="unit" maxlength="20" value="{{ old('unit', $product?->unit) }}" placeholder="kg, liter, butir" required>
                </div>
            </div>
            <div class="my-3">
                <label class="form-label" for="description">Deskripsi</label>
                <textarea class="form-control" id="description" name="description" rows="3" maxlength="2000">{{ old('description', $product?->description) }}</textarea>
            </div>
            <div class="form-check mb-4">
                <input class="form-check-input" id="is_active" name="is_active" type="checkbox" value="1" @checked((bool) old('is_active', $product?->is_active ?? true))>
                <label class="form-check-label" for="is_active">Tampilkan di etalase dan izinkan pemesanan</label>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-success" type="submit">{{ $product ? 'Simpan perubahan' : 'Tambah produk' }}</button>
                <a class="btn btn-outline-secondary" href="{{ route('owner.store.products.index') }}">Batal</a>
            </div>
        </div>
    </form>
@endsection
