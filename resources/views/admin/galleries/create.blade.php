@extends('layouts.admin')

@section('title', 'Tambah Foto Galeri')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Tambah Foto Galeri</h2>
        <p class="text-muted small mb-0">Unggah foto baru ke galeri Parfumé Atelier.</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger small">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="atelier-card p-4">
        <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="title" class="form-label">Judul Foto</label>
                <input type="text" name="title" id="title" class="form-control"
                       value="{{ old('title') }}" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Keterangan (Opsional)</label>
                <textarea name="description" id="description" rows="3" class="form-control">{{ old('description') }}</textarea>
            </div>

            <div class="mb-4">
                <label for="image" class="form-label">File Gambar (JPG, JPEG, PNG, WEBP — max 2MB)</label>
                <input type="file" name="image" id="image" class="form-control" accept="image/*" required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-dark px-4">Simpan</button>
                <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection