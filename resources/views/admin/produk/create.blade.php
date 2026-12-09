@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Tambah Produk Parfum</h2>
        <p class="text-muted small mb-0">Tambahkan koleksi parfum baru ke dalam katalog Parfumé Atelier.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="atelier-card p-4">
        <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Produk</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Oud Royale" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Brand</label>
                    <input type="text" name="brand" class="form-control" value="{{ old('brand') }}" placeholder="Contoh: Parfumé Atelier" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Kategori Aroma</label>
                    <input type="text" name="category" class="form-control" value="{{ old('category') }}" placeholder="Contoh: Woody / Floral" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Volume</label>
                    <input type="text" name="volume" class="form-control" value="{{ old('volume') }}" placeholder="Contoh: 100 ml" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Gender / Target</label>
                    <input type="text" name="gender" class="form-control" value="{{ old('gender') }}" placeholder="Contoh: Unisex" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Harga (Rp)</label>
                    <input type="number" name="price" class="form-control" value="{{ old('price') }}" min="0" placeholder="Contoh: 450000" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="description" rows="3" class="form-control" placeholder="Tuliskan karakter aroma dan detail produk..." required>{{ old('description') }}</textarea>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Gambar Produk (Opsional)</label>
                <input type="file" name="image" class="form-control" accept="image/*">
                <div class="form-text">Format: JPG, JPEG, PNG, WEBP (maks. 2MB).</div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-dark px-4">Simpan Produk</button>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary px-4">Kembali</a>
            </div>
        </form>
    </div>
@endsection