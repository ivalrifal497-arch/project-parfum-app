@extends('layouts.admin')

@section('title', 'Edit Foto Galeri')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Edit Foto Galeri</h2>
        <p class="text-muted small mb-0">Perbarui detail atau ganti foto galeri.</p>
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
        <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="title" class="form-label">Judul Foto</label>
                <input type="text" name="title" id="title" class="form-control"
                       value="{{ old('title', $gallery->title) }}" required>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Keterangan (Opsional)</label>
                <textarea name="description" id="description" rows="3" class="form-control">{{ old('description', $gallery->description) }}</textarea>
            </div>

            <div class="mb-4">
                <label for="image" class="form-label">Ganti Gambar (Opsional, max 2MB)</label>
                <input type="file" name="image" id="image" class="form-control" accept="image/*">
                @if ($gallery->image)
                    <div class="mt-2">
                        <img src="{{ asset('storage/' . $gallery->image) }}"
                             alt="{{ $gallery->title }}"
                             style="width: 120px; height: 80px; object-fit: cover;"
                             class="rounded border">
                    </div>
                @endif
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-dark px-4">Update</button>
                <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection