@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Edit Produk Parfum</h2>
        <p class="text-muted small mb-0">Perbarui informasi koleksi parfum pada katalog Parfumé Atelier.</p>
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
        <form action="{{ route('admin.produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Produk</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $produk->name) }}" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Brand</label>
                    <input type="text" name="brand" class="form-control" value="{{ old('brand', $produk->brand) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Kategori Aroma</label>
                    <input type="text" name="category" class="form-control" value="{{ old('category', $produk->category) }}" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Volume</label>
                    <input type="text" name="volume" class="form-control" value="{{ old('volume', $produk->volume) }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Gender / Target</label>
                    <input type="text" name="gender" class="form-control" value="{{ old('gender', $produk->gender) }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label fw-semibold">Harga (Rp)</label>
                    <input type="number" name="price" class="form-control" value="{{ old('price', $produk->price) }}" min="0" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="description" rows="3" class="form-control" required>{{ old('description', $produk->description) }}</textarea>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Ganti Gambar Produk (Opsional)</label>
                @if($produk->image_url)
                    <div class="mb-2">
                        <img src="{{ asset($produk->image_url) }}" alt="{{ $produk->name }}" width="95" height="95" style="object-fit: cover; border-radius: 6px; border: 1px solid #dee2e6;">
                    </div>
                @endif
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-dark px-4">Update Produk</button>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary px-4">Kembali</a>
            </div>
        </form>
    </div>
@endsection