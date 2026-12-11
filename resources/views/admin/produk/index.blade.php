@extends('layouts.admin')

@section('title', 'Data Produk')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-normal m-0">Data Produk</h3>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.produk.create') }}" class="btn btn-dark btn-sm px-3 py-2">+ Tambah Produk</a>
            <a href="{{ route('admin.laporan.produk.pdf') }}" class="btn btn-outline-danger btn-sm px-3 py-2">Cetak PDF</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table id="dataTable" class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Image</th>
                            <th>Nama Produk</th>
                            <th>Brand & Aroma</th>
                            <th>Deskripsi</th>
                            <th>Harga</th>
                            <th style="width: 130px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($perfumes as $index => $item)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="text-center">
                                @if($item->image_url)
                                    @php
                                        $imgSrc = \Illuminate\Support\Str::startsWith($item->image_url, ['http://', 'https://'])
                                            ? $item->image_url
                                            : asset($item->image_url);
                                    @endphp
                                    <img src="{{ $imgSrc }}"
                                         alt="{{ $item->name }}"
                                         width="75"
                                         height="55"
                                         style="object-fit: cover; border-radius: 4px; border: 1px solid #ddd;">
                                @else
                                    <span class="text-muted small">No Image</span>
                                @endif
                            </td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->brand }} - {{ $item->category }} ({{ $item->volume }})</td>
                            <td>{{ \Illuminate\Support\Str::limit($item->description, 55) }}</td>
                            <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('admin.produk.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('admin.produk.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection