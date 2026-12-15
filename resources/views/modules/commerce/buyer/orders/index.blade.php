@extends('modules.dashboard.layouts.app')

@section('title', 'Pesanan Saya')
@section('heading', 'Pesanan Saya')
@section('description', 'Riwayat transaksi simulasi dan status distribusi.')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light"><tr><th>Nomor</th><th>Peternakan</th><th>Total</th><th>Pembayaran</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong><small class="d-block text-secondary">{{ $order->created_at->format('d/m/Y H:i') }}</small></td>
                            <td>{{ $order->client->nama_peternakan ?? 'Peternakan' }}</td>
                            <td>Rp{{ number_format((float) $order->total, 0, ',', '.') }}</td>
                            <td>{{ $order->payment->status === 'succeeded' ? 'Berhasil (simulasi)' : 'Gagal (simulasi)' }}</td>
                            <td>{{ str_replace('_', ' ', ucfirst($order->status)) }}</td>
                            <td><a class="btn btn-sm btn-outline-success" href="{{ route('buyer.orders.show', $order) }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-4">Kamu belum memiliki pesanan. <a href="{{ route('store.index') }}">Lihat etalase</a>.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $orders->links() }}</div>
@endsection
