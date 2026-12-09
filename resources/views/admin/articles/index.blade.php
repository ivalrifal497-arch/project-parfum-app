@extends('layouts.admin')

@section('title', 'Artikel & Berita')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Artikel & Berita</h2>
            <p class="text-muted small mb-0">Kelola artikel dan informasi Parfumé Atelier.</p>
        </div>
        <a href="{{ route('admin.articles.create') }}" class="btn btn-dark btn-sm px-3">
            + Tambah Artikel
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
    @endif

    <div class="atelier-card p-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Ringkasan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($articles as $index => $article)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if ($article->image)
                                    @php
                                        $imgSrc = \Illuminate\Support\Str::startsWith($article->image, ['uploads/', 'images/'])
                                            ? asset($article->image)
                                            : asset('storage/' . $article->image);
                                    @endphp
                                    <img src="{{ $imgSrc }}"
                                         alt="{{ $article->title }}"
                                         style="width: 64px; height: 48px; object-fit: cover;"
                                         class="rounded">
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $article->title }}</td>
                            <td class="text-muted small">{{ \Illuminate\Support\Str::limit(strip_tags($article->content), 80) }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-sm btn-outline-secondary">
                                    Edit
                                </a>
                                <form action="{{ route('admin.articles.destroy', $article) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada data artikel.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection