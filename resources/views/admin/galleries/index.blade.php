@extends('layouts.admin')

@section('title', 'Data Galeri')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Data Galeri</h2>
            <p class="text-muted small mb-0">Kelola koleksi foto galeri Parfumé Atelier.</p>
        </div>
        <a href="{{ route('admin.galleries.create') }}" class="btn btn-dark">+ Tambah Foto</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
    @endif

    <div class="atelier-card p-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">#</th>
                        <th style="width: 110px;">Foto</th>
                        <th>Judul</th>
                        <th>Keterangan</th>
                        <th style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($galleries as $index => $gallery)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if ($gallery->image)
                                    <img src="{{ asset('storage/' . $gallery->image) }}"
                                         alt="{{ $gallery->title }}"
                                         style="width: 80px; height: 56px; object-fit: cover;"
                                         class="rounded border">
                                @else
                                    <span class="text-muted small">Tidak ada</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $gallery->title }}</td>
                            <td class="text-muted small">{{ \Illuminate\Support\Str::limit($gallery->description, 80) ?: '-' }}</td>
                            <td>
                                <a href="{{ route('admin.galleries.edit', $gallery) }}" class="btn btn-sm btn-outline-dark">Edit</a>
                                <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus foto galeri ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada data galeri.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection