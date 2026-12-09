@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row align-items-center g-4">
        <div class="col-md-5">
            <img src="{{ asset($perfume->image_url) }}"
                 class="img-fluid rounded"
                 alt="{{ $perfume->name }}">
        </div>

        <div class="col-md-7">
            <h2>{{ $perfume->name }}</h2>
            <h4 class="text-muted">
                Rp{{ number_format($perfume->price, 0, ',', '.') }}
            </h4>

            <p><strong>Brand:</strong> {{ $perfume->brand }}</p>
            <p><strong>Aroma:</strong> {{ $perfume->category }}</p>
            <p><strong>Ukuran:</strong> {{ $perfume->volume }}</p>
            <p><strong>Untuk:</strong> {{ $perfume->gender }}</p>
            <p>{{ $perfume->description }}</p>

            <a href="{{ route('produk') }}" class="btn btn-outline-dark">
                Kembali ke Produk
            </a>
        </div>
    </div>
</div>
@endsection