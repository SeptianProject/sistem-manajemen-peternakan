@extends('modules.dashboard.layouts.app')

@section('title', 'Dashboard Pengepul')
@section('heading', 'Selamat datang, '.auth()->user()->nama.'!')
@section('description', 'Temukan produk hasil peternakan dan pantau distribusi pesanan.')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-sm-6">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <p class="text-secondary mb-1">Total pesanan</p><strong class="fs-3">{{ $orderCount }}</strong>
            </div></div>
        </div>
        <div class="col-sm-6">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <p class="text-secondary mb-3">Mulai belanja</p><a class="btn btn-success" href="{{ route('store.index') }}">Buka etalase produk</a>
            </div></div>
        </div>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 mb-0">Pesanan terbaru</h2>
                <a href="{{ route('buyer.orders.index') }}">Lihat semua</a>
            </div>
            @forelse ($orders as $order)
                <div class="d-flex justify-content-between align-items-center border-bottom py-3 gap-3">
                    <div><strong>{{ $order->order_number }}</strong><span class="d-block small text-secondary">{{ $order->created_at->format('d/m/Y') }} · {{ str_replace('_', ' ', ucfirst($order->status)) }}</span></div>
                    <a class="btn btn-sm btn-outline-success" href="{{ route('buyer.orders.show', $order) }}">Detail</a>
                </div>
            @empty
                <p class="text-secondary mb-0">Belum ada pesanan. <a href="{{ route('store.index') }}">Jelajahi produk</a>.</p>
            @endforelse
        </div>
    </div>
@endsection
