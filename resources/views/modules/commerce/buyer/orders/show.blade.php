@extends('modules.dashboard.layouts.app')

@section('title', 'Detail Pesanan')
@section('heading', 'Detail Pesanan')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <p class="text-secondary mb-1">Nomor pesanan</p>
            <h2 class="h5 fw-bold">{{ $order->order_number }}</h2>
            <p>Peternakan: <strong>{{ $order->client->nama_peternakan }}</strong></p>
            <p>Status pesanan: <strong>{{ str_replace('_', ' ', ucfirst($order->status)) }}</strong></p>
            <p>Status pembayaran simulasi: <strong>{{ ucfirst($order->payment->status) }}</strong> ({{ $order->payment->method }})</p>
            @foreach ($order->items as $item)
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span>{{ $item->product_name }} · {{ number_format((float) $item->quantity, 2, ',', '.') }} {{ $item->unit }}</span>
                    <strong>Rp{{ number_format((float) $item->line_total, 0, ',', '.') }}</strong>
                </div>
            @endforeach
            <p class="d-flex justify-content-between fs-5 mt-3"><span>Total simulasi</span><strong>Rp{{ number_format((float) $order->total, 0, ',', '.') }}</strong></p>
            <p class="small text-secondary">Referensi demo: {{ $order->payment->reference }}. Tidak ada uang sungguhan yang diproses.</p>
        </div>
    </div>
    <a class="btn btn-link px-0 mt-3" href="{{ route('buyer.orders.index') }}">Kembali ke pesanan saya</a>
@endsection
