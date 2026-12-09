@extends('layouts.admin')

@section('title', 'Tambah Artikel')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Tambah Artikel</h2>
        <p class="text-muted small mb-0">Buat artikel atau berita baru untuk Parfumé Atelier.</p>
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
        <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="title" class="form-label">Judul Artikel</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
            </div>

            <div class="mb-3">
                <label for="content" class="form-label">Isi Artikel</label>
                <textarea name="content" id="content" rows="6" class="form-control" required>{{ old('content') }}</textarea>
            </div>

            <div class="mb-4">
                <label for="image" class="form-label">Gambar (Opsional, max 2MB)</label>
                <input type="file" name="image" id="image" class="form-control" accept="image/*">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-dark px-4">Simpan</button>
                <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary px-4">Batal</a>
            </div>
        </form>
    </div>
@endsection