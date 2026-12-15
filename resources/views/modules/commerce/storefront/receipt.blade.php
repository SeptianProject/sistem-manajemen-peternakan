@extends('modules.commerce.storefront.layout')

@section('title', 'Detail Pesanan')

@section('content')
    @if ($order->payment->status === 'succeeded')
        <div class="alert alert-success">
            <h1 class="h4">Simulasi pembayaran berhasil</h1>
            <p class="mb-0">Pesanan tercatat dan stok produk telah diperbarui. Tidak ada pembayaran sungguhan yang diproses.</p>
        </div>
    @else
        <div class="alert alert-danger">
            <h1 class="h4">Simulasi pembayaran gagal</h1>
            <p class="mb-0">Pesanan tercatat sebagai gagal dan stok produk tidak berubah.</p>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-sm-row justify-content-between gap-3 mb-4">
                <div><p class="text-secondary mb-1">Nomor pesanan</p><h2 class="h5 fw-bold">{{ $order->order_number }}</h2></div>
                <div><p class="text-secondary mb-1">Peternakan</p><strong>{{ $order->client->nama_peternakan }}</strong></div>
                <div><p class="text-secondary mb-1">Status pesanan</p><span class="badge text-bg-secondary">{{ str_replace('_', ' ', ucfirst($order->status)) }}</span></div>
            </div>
            <h3 class="h6 fw-bold">Produk</h3>
            @foreach ($order->items as $item)
                <div class="d-flex justify-content-between gap-3 border-bottom py-2">
                    <span>{{ $item->product_name }} · {{ number_format((float) $item->quantity, 2, ',', '.') }} {{ $item->unit }}</span>
                    <strong>Rp{{ number_format((float) $item->line_total, 0, ',', '.') }}</strong>
                </div>
            @endforeach
            <p class="d-flex justify-content-between fs-5 mt-3"><span>Total simulasi</span><strong>Rp{{ number_format((float) $order->total, 0, ',', '.') }}</strong></p>
            <p class="small text-secondary mb-0">Referensi demo: {{ $order->payment->reference }}</p>
        </div>
    </div>

    @auth
        @if (auth()->user()->role === 'pengepul')
            <a class="btn btn-success mt-3" href="{{ route('buyer.orders.index') }}">Lihat pesanan saya</a>
        @endif
    @else
        <p class="mt-3 text-secondary">Simpan halaman ini untuk melihat ringkasan pesanan tamu di sesi browser ini.</p>
    @endauth
@endsection
