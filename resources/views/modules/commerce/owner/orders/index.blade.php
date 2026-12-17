@extends('modules.dashboard.layouts.app')

@section('title', 'Pesanan Penjualan')
@section('heading', 'Pesanan Penjualan')
@section('description', 'Pantau pembayaran simulasi dan proses distribusi pesanan.')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light"><tr><th>Nomor</th><th>Pembeli</th><th>Total</th><th>Pembayaran</th><th>Proses</th><th></th></tr></thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong><small class="d-block text-secondary">{{ $order->created_at->format('d/m/Y H:i') }}</small></td>
                            <td>{{ $order->buyer_name }}<small class="d-block text-secondary">{{ $order->buyer_phone }}</small></td>
                            <td>Rp{{ number_format((float) $order->total, 0, ',', '.') }}</td>
                            <td><span class="badge {{ $order->payment->status === 'succeeded' ? 'text-bg-success' : 'text-bg-danger' }}">{{ $order->payment->status === 'succeeded' ? 'Berhasil (simulasi)' : 'Gagal (simulasi)' }}</span></td>
                            <td>{{ str_replace('_', ' ', ucfirst($order->status)) }}</td>
                            <td><a class="btn btn-sm btn-outline-success" href="{{ route('owner.store.orders.show', $order) }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $orders->links() }}</div>
@endsection
