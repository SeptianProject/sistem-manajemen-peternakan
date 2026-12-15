@extends('modules.dashboard.layouts.app')

@section('title', 'Detail '.$label)
@section('eyebrow', 'Manajemen Data')
@section('heading', 'Detail '.$label)
@section('description', 'Informasi lengkap untuk data '.$label.'.')

@section('content')
    <section class="dashboard-panel management-panel">
        <header class="management-form-heading">
            <span class="management-heading-icon" aria-hidden="true"><i class="bi bi-eye"></i></span>
            <div>
                <h2>{{ $label }} #{{ $item->id }}</h2>
                <p>Rincian data yang tersimpan di sistem.</p>
            </div>
        </header>

        <dl class="row g-3 mb-4">
            @foreach ($details as $detail)
                <div class="col-md-6">
                    <div class="border rounded-3 h-100 p-3">
                        <dt class="small text-secondary mb-1">{{ $detail['label'] }}</dt>
                        <dd class="mb-0 fw-medium text-break">{{ $detail['value'] }}</dd>
                    </div>
                </div>
            @endforeach
        </dl>

        <footer class="management-form-actions">
            <a href="{{ route('management.'.$resource.'.index') }}" class="management-button management-button-cancel">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                <span>Kembali</span>
            </a>
            <a href="{{ route('management.'.$resource.'.edit', $item->id) }}" class="management-button management-button-primary">
                <i class="bi bi-pencil" aria-hidden="true"></i>
                <span>Edit {{ $label }}</span>
            </a>
        </footer>
    </section>
@endsection
