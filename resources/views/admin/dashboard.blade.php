@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Dashboard Admin</h2>
        <p class="text-muted small mb-0">Ringkasan data dan pengelolaan katalog Parfumé Atelier.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        <div class="col-md-4">
            <div class="atelier-card p-4">
                <div class="text-muted small text-uppercase fw-semibold">Total Produk Parfum</div>
                <h2 class="fw-bold my-2">{{ $totalProduk }}</h2>
                <p class="text-muted small mb-3">Koleksi parfum aktif di katalog</p>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-dark btn-sm px-3">
                    Kelola Produk
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="atelier-card p-4">
                <div class="text-muted small text-uppercase fw-semibold">Total Akun Admin</div>
                <h2 class="fw-bold my-2">{{ $totalUser }}</h2>
                <p class="text-muted small mb-3">Pengguna terautentikasi sistem</p>
                <span class="badge text-bg-secondary">Aktif</span>
            </div>
        </div>
    </div>
@endsection