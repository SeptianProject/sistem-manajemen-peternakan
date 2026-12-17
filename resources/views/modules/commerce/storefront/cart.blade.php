@extends('modules.commerce.storefront.layout')

@section('title', 'Keranjang Belanja')

@section('content')
    <div class="d-flex justify-content-between align-items-center gap-3 mb-4">
        <div>
            <p class="text-success fw-semibold text-uppercase small mb-2">Belanja</p>
            <h1 class="h2 fw-bold mb-0">Keranjang belanja</h1>
        </div>
        <a href="{{ route('store.index') }}" class="btn btn-outline-success">Lanjut belanja</a>
    </div>

    @if ($items->isEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <p class="text-secondary">Keranjangmu masih kosong.</p>
                <a href="{{ route('store.index') }}" class="btn btn-success">Lihat produk</a>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Produk</th><th>Jumlah</th><th>Subtotal</th><th>Ketersediaan</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td><strong>{{ $item['product']->name }}</strong><div class="small text-secondary">{{ $item['product']->client->nama_peternakan }}</div></td>
                                <td>{{ number_format($item['quantity'], 2, ',', '.') }} {{ $item['product']->unit }}</td>
                                <td>Rp{{ number_format((float) $item['subtotal'], 0, ',', '.') }}</td>
                                <td>
                                    @if ($item['available'])
                                        <span class="badge text-bg-success">Tersedia</span>
                                    @else
                                        <span class="badge text-bg-danger">Stok tidak cukup / tidak aktif</span>
                                    @endif
                                </td>
                                <td>
                                    <form method="post" action="{{ route('store.cart.items.destroy', $item['product']) }}">
                                        @csrf
                                        @method('delete')
                                        <button class="btn btn-sm btn-outline-danger" type="submit" aria-label="Hapus {{ $item['product']->name }}"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-body d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                <p class="mb-0 fs-5">Total <strong>Rp{{ number_format($total, 0, ',', '.') }}</strong></p>
                @if ($items->every(fn (array $item): bool => $item['available']))
                    <a href="{{ route('store.checkout') }}" class="btn btn-success">Lanjut ke pembayaran simulasi</a>
                @else
                    <button class="btn btn-success" type="button" disabled>Lanjut ke checkout</button>
                @endif
            </div>
        </div>
    @endif
@endsection
