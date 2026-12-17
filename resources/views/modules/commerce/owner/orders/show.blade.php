@extends('modules.dashboard.layouts.app')

@section('title', 'Detail Pesanan')
@section('heading', 'Detail Pesanan')

@section('content')
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between gap-3">
                <div><small class="text-secondary">Nomor pesanan</small><h2 class="h5">{{ $order->order_number }}</h2></div>
                <div><small class="text-secondary">Status</small><p class="fw-semibold">{{ str_replace('_', ' ', ucfirst($order->status)) }}</p></div>
                <div><small class="text-secondary">Pembayaran simulasi</small><p class="fw-semibold">{{ ucfirst($order->payment->status) }} · {{ $order->payment->method }}</p></div>
            </div>
            <hr>
            <h3 class="h6">Informasi penerima</h3>
            <p class="mb-1">{{ $order->buyer_name }} · {{ $order->buyer_phone }}</p>
            <p class="text-secondary">{{ $order->delivery_address }}</p>
            <h3 class="h6 mt-4">Item pesanan</h3>
            @foreach ($order->items as $item)
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span>{{ $item->product_name }} · {{ number_format((float) $item->quantity, 2, ',', '.') }} {{ $item->unit }}</span>
                    <strong>Rp{{ number_format((float) $item->line_total, 0, ',', '.') }}</strong>
                </div>
            @endforeach
            <p class="d-flex justify-content-between fs-5 mt-3"><span>Total</span><strong>Rp{{ number_format((float) $order->total, 0, ',', '.') }}</strong></p>
            <p class="small text-secondary">Referensi simulasi: {{ $order->payment->reference }}. Tidak ada pembayaran sungguhan.</p>
        </div>
    </div>
    @php
        $nextStatus = ['paid' => 'processing', 'processing' => 'shipped', 'shipped' => 'completed'][$order->status] ?? null;
    @endphp
    @if ($nextStatus)
        <form method="post" action="{{ route('owner.store.orders.status', $order) }}" class="d-flex flex-wrap align-items-center gap-2">
            @csrf
            @method('patch')
            <input type="hidden" name="status" value="{{ $nextStatus }}">
            <button type="submit" class="btn btn-success">Tandai {{ str_replace('_', ' ', $nextStatus) }}</button>
            <span class="text-secondary small">Perubahan status mengikuti tahap distribusi berikutnya.</span>
        </form>
    @endif
    <a class="btn btn-link px-0 mt-3" href="{{ route('owner.store.orders.index') }}">Kembali ke daftar pesanan</a>
@endsection
