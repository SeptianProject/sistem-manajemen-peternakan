<div>
    @extends('layouts.auth')

    @section('title', 'Daftar sebagai Pengepul')

    @section('content')
    <h2 class="auth-title">Daftar Akun Pengepul</h2>
    <p class="auth-subtitle">Buat akun untuk berbelanja dan memantau riwayat pesanan.</p>

    @if ($errors->any())
        <div class="auth-message auth-message--error">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('register.aggregator.store') }}" method="post" class="auth-form--compact">
        @csrf
        <div class="auth-field">
            <label for="nama" class="auth-label">Nama / nama usaha</label>
            <input type="text" id="nama" name="nama" class="form-control auth-control" maxlength="100" required value="{{ old('nama') }}">
        </div>
        <div class="auth-field">
            <label for="no_telp" class="auth-label">Nomor telepon</label>
            <input type="text" id="no_telp" name="no_telp" class="form-control auth-control" maxlength="20" required value="{{ old('no_telp') }}">
        </div>
        <div class="auth-field">
            <label for="username" class="auth-label">Username</label>
            <input type="text" id="username" name="username" class="form-control auth-control" minlength="4" maxlength="30" required value="{{ old('username') }}">
        </div>
        @foreach ([['password', 'Kata sandi'], ['password_confirmation', 'Konfirmasi kata sandi']] as [$id, $label])
            <div class="auth-field">
                <label for="{{ $id }}" class="auth-label">{{ $label }}</label>
                <input type="password" id="{{ $id }}" name="{{ $id }}" class="form-control auth-control" required>
            </div>
        @endforeach
        <button type="submit" class="btn-daftar btn-auth mt-3">Buat akun pengepul</button>
    </form>
    <p class="auth-divider">Sudah punya akun?</p>
    <p class="auth-footer"><a href="{{ route('login') }}" class="auth-link">Masuk di sini</a></p>
    @endsection
</div>
