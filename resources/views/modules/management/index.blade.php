@extends('modules.dashboard.layouts.app')

@section('title', $label)
@section('eyebrow', 'Manajemen Data')
@section('heading', $label)
@section('description', 'Kelola data '.$label.' dengan aman dan terstruktur.')

@section('content')
    <section class="dashboard-panel management-panel">
        <div class="management-toolbar">
            <div class="management-heading">
                <span class="management-heading-icon" aria-hidden="true"><i class="bi bi-grid"></i></span>
                <div>
                    <h2>{{ $label }}</h2>
                    <p>{{ $items->total() }} data terdaftar</p>
                </div>
            </div>
            <a href="{{ route('management.'.$resource.'.create') }}" class="management-button management-button-primary">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                <span>Tambah {{ $label }}</span>
            </a>
        </div>

        @if (session('success'))
            <div class="management-alert" role="status">
                <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="management-table-wrap">
            <table class="management-table">
                <thead>
                    <tr>
                        <th scope="col" class="management-id-column">ID</th>
                        <th scope="col">Informasi Data</th>
                        <th scope="col" class="management-actions-column">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        @php
                            $attributes = collect($item->getAttributes())->except(['id', 'client_id', 'created_at', 'updated_at', 'password', 'remember_token']);
                        @endphp
                        <tr>
                            <td class="management-id-cell"><span>#{{ $item->id }}</span></td>
                            <td>
                                <div class="management-data-grid">
                                    @foreach ($attributes as $key => $value)
                                        <div class="management-data-item">
                                            <span class="management-data-label">{{ ucfirst(str_replace('_', ' ', $key)) }}</span>
                                            @if ($key === 'status')
                                                <span class="management-status" data-status="{{ strtolower((string) $value) }}">{{ ucfirst((string) $value) }}</span>
                                            @else
                                                <span class="management-data-value">{{ filled($value) ? $value : '—' }}</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                            <td class="management-actions-cell">
                                <a href="{{ route('management.'.$resource.'.show', $item->id) }}" class="management-button management-button-edit" aria-label="Lihat detail {{ $label }} #{{ $item->id }}" title="Lihat detail">
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                    <span>Detail</span>
                                </a>
                                <a href="{{ route('management.'.$resource.'.edit', $item->id) }}" class="management-button management-button-edit">
                                    <i class="bi bi-pencil" aria-hidden="true"></i>
                                    <span>Edit</span>
                                </a>
                                <form action="{{ route('management.'.$resource.'.destroy', $item->id) }}" method="post" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="management-button management-button-delete" onclick="return confirm('Hapus data ini?')">
                                        <i class="bi bi-trash3" aria-hidden="true"></i>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">
                                <div class="management-empty-state">
                                    <span class="management-empty-icon" aria-hidden="true"><i class="bi bi-inbox"></i></span>
                                    <strong>Belum ada data {{ strtolower($label) }}</strong>
                                    <p>Mulai dengan menambahkan data pertama.</p>
                                    <a href="{{ route('management.'.$resource.'.create') }}" class="management-button management-button-primary">
                                        <i class="bi bi-plus-lg" aria-hidden="true"></i>
                                        <span>Tambah data</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($items->hasPages())
            <div class="management-pagination">
                <p>Menampilkan <strong>{{ $items->firstItem() }}</strong>–<strong>{{ $items->lastItem() }}</strong> dari <strong>{{ $items->total() }}</strong> data</p>
                {{ $items->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </section>
@endsection
