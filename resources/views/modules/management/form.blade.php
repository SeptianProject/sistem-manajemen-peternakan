@extends('modules.dashboard.layouts.app')

@section('title', ($item ? 'Edit ' : 'Tambah ').$label)
@section('eyebrow', 'Manajemen Data')
@section('heading', ($item ? 'Edit ' : 'Tambah ').$label)
@section('description', $item ? 'Perbarui informasi '.$label.' dengan teliti.' : 'Lengkapi informasi untuk menambahkan '.$label.' baru.')

@section('content')
    <section class="dashboard-panel management-panel management-form-panel">
        <header class="management-form-heading">
            <span class="management-heading-icon" aria-hidden="true">
                <i class="bi {{ $item ? 'bi-pencil-square' : 'bi-plus-lg' }}"></i>
            </span>
            <div>
                <h2>{{ $item ? 'Perbarui '.$label : 'Data '.$label.' Baru' }}</h2>
                <p>{{ $item ? 'Sesuaikan informasi di bawah, lalu simpan perubahan.' : 'Isi setiap informasi yang diperlukan untuk melanjutkan.' }}</p>
            </div>
        </header>

        @if ($errors->any())
            <div class="management-alert management-alert-error" role="alert">
                <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
                <span>Periksa kembali isian yang ditandai sebelum menyimpan.</span>
            </div>
        @endif

        <form method="post" action="{{ $item ? route('management.'.$resource.'.update', $item->id) : route('management.'.$resource.'.store') }}">
            @csrf
            @if ($item) @method('PUT') @endif
            <div class="row g-4 management-form-fields">
                @foreach ($fields as $field)
                    @php
                        $value = old($field, $item?->{$field});
                        $fieldLabel = ucfirst(str_replace('_', ' ', $field));
                        $options = match ($field) {
                            'client_id' => $clients,
                            'ternak_id' => $ternak,
                            'kandang_id' => $kandang,
                            'petugas_id' => $petugas,
                            'jenis_ternak_id' => $jenisTernak,
                            'jenis_produksi_id' => $jenisProduksi,
                            'tindakan_id' => $tindakan,
                            'jabatan_id' => $jabatan,
                            'user_id' => $users,
                            default => null,
                        };
                    @endphp
                    <div class="col-md-6 management-form-field">
                        <label class="form-label" for="{{ $field }}">{{ $fieldLabel }}</label>
                        @if ($options)
                            <select class="form-select @error($field) is-invalid @enderror" id="{{ $field }}" name="{{ $field }}">
                                <option value="">Pilih...</option>
                                @foreach ($options as $option)
                                    <option value="{{ $option->id }}" @selected((string) $value === (string) $option->id)>{{ $option->nama ?? $option->nama_peternakan ?? $option->id }}</option>
                                @endforeach
                            </select>
                        @elseif (in_array($field, ['diagnosa']))
                            <textarea class="form-control @error($field) is-invalid @enderror" id="{{ $field }}" name="{{ $field }}">{{ $value }}</textarea>
                        @elseif ($field === 'password')
                            <input type="password" class="form-control @error($field) is-invalid @enderror" id="{{ $field }}" name="{{ $field }}" @required(!$item)>
                        @elseif (in_array($field, ['status', 'role', 'jenis_kelamin']))
                            <select class="form-select @error($field) is-invalid @enderror" id="{{ $field }}" name="{{ $field }}">
                                @foreach (match ($field) { 'status' => ($resource === 'ternak' ? ['aktif','terjual','mati'] : ['aktif','nonaktif']), 'role' => ['admin','pemilik','petugas'], default => ['jantan','betina'] } as $option)
                                    <option value="{{ $option }}" @selected($value === $option)>{{ ucfirst($option) }}</option>
                                @endforeach
                            </select>
                        @else
                            <input type="{{ str_contains($field, 'tgl_') ? 'date' : (in_array($field, ['jumlah','kapasitas','suhu_min','suhu_max','berat_badan','suhu_badan']) ? 'number' : 'text') }}" step="0.01" class="form-control @error($field) is-invalid @enderror" id="{{ $field }}" name="{{ $field }}" value="{{ $value }}" @if ($field === 'password') autocomplete="new-password" @endif>
                        @endif
                        @if ($field === 'password' && $item)
                            <small class="management-field-hint">Kosongkan jika tidak ingin mengganti password.</small>
                        @endif
                        @error($field) <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                @endforeach
            </div>

            <footer class="management-form-actions">
                <a href="{{ route('management.'.$resource.'.index') }}" class="management-button management-button-cancel">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                    <span>Batal</span>
                </a>
                <button type="submit" class="management-button management-button-primary">
                    <i class="bi bi-check2" aria-hidden="true"></i>
                    <span>{{ $item ? 'Simpan Perubahan' : 'Simpan Data' }}</span>
                </button>
            </footer>
        </form>
    </section>
@endsection
