@extends('modules.commerce.storefront.layout')

@section('title', 'Checkout Simulasi')

@section('content')
    <p class="text-success fw-semibold text-uppercase small mb-2">Langkah terakhir</p>
    <h1 class="h2 fw-bold mb-4">Checkout & pembayaran simulasi</h1>

    <div class="alert alert-warning">
        <strong>Mode simulasi:</strong> pembayaran ini tidak terhubung ke bank, e-wallet, atau penyedia pembayaran sungguhan. Pilih hasil simulasi untuk menguji alur pesanan.
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <form method="post" action="{{ route('store.checkout.store') }}" class="card border-0 shadow-sm">
                @csrf
                <div class="card-body p-4">
                    <input type="hidden" name="checkout_token" value="{{ $checkoutToken }}">
                    <h2 class="h5 fw-bold mb-3">Informasi penerima</h2>
                    <div class="mb-3">
                        <label class="form-label" for="buyer_name">Nama</label>
                        <input class="form-control" id="buyer_name" name="buyer_name" maxlength="100" value="{{ old('buyer_name', $buyer?->nama) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="buyer_phone">Nomor telepon</label>
                        <input class="form-control" id="buyer_phone" name="buyer_phone" maxlength="20" value="{{ old('buyer_phone', $buyer?->no_telp) }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="delivery_address">Alamat distribusi</label>
                        <textarea class="form-control" id="delivery_address" name="delivery_address" rows="3" maxlength="1000" required>{{ old('delivery_address') }}</textarea>
                    </div>

                    <h2 class="h5 fw-bold mb-3">Metode pembayaran demo</h2>
                    <div class="mb-4">
                        <select class="form-select" name="payment_method" required>
                            <option value="">Pilih metode</option>
                            <option value="bank_transfer" @selected(old('payment_method') === 'bank_transfer')>Transfer bank (demo)</option>
                            <option value="e_wallet" @selected(old('payment_method') === 'e_wallet')>E-wallet (demo)</option>
                            <option value="qris" @selected(old('payment_method') === 'qris')>QRIS (demo)</option>
                        </select>
                    </div>
                    <fieldset class="mb-4">
                        <legend class="form-label">Hasil simulasi</legend>
                        <div class="form-check">
                            <input class="form-check-input" id="simulation-success" type="radio" name="simulation_outcome" value="success" @checked(old('simulation_outcome', 'success') === 'success') required>
                            <label class="form-check-label" for="simulation-success">Berhasil — konfirmasi pesanan dan kurangi stok</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" id="simulation-failed" type="radio" name="simulation_outcome" value="failed" @checked(old('simulation_outcome') === 'failed') required>
                            <label class="form-check-label" for="simulation-failed">Gagal — catat kegagalan, stok tetap</label>
                        </div>
                    </fieldset>
                    <button class="btn btn-success w-100" type="submit">Buat pesanan simulasi</button>
                </div>
            </form>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold mb-3">Ringkasan pesanan</h2>
                    @foreach ($items as $item)
                        <div class="d-flex justify-content-between gap-3 py-2 border-bottom">
                            <span>{{ $item['product']->name }}<small class="d-block text-secondary">{{ number_format($item['quantity'], 2, ',', '.') }} {{ $item['product']->unit }}</small></span>
                            <strong>Rp{{ number_format((float) $item['subtotal'], 0, ',', '.') }}</strong>
                        </div>
                    @endforeach
                    <p class="d-flex justify-content-between fs-5 mt-3 mb-0"><span>Total</span><strong>Rp{{ number_format($total, 0, ',', '.') }}</strong></p>
                </div>
            </div>
        </div>
    </div>
@endsection
