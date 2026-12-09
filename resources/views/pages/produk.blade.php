@extends('layouts.app')

@section('content')
<style>
    .product-image {
        width: 100%;
        height: 250px;
        object-fit: cover;
        object-position: center;
    }

    .product-card {
        height: 100%;
        border: none;
        border-radius: 10px;
        overflow: hidden;
        transition: 0.3s ease;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15) !important;
    }

    .product-name {
        font-weight: bold;
    }

    .product-price {
        font-weight: bold;
    }

    .pagination {
        justify-content: center;
        margin-top: 20px;
    }
</style>

<div class="container py-5">
    <div class="text-center mb-4">
        <h1 class="fw-bold">Koleksi Parfum</h1>
        <p class="text-muted">Temukan aroma favorit Anda.</p>
    </div>

    <div class="row mt-4">
        @forelse($perfumes as $perfume)
        <div class="col-md-4 mb-4">
            <div class="card product-card shadow-sm">
                <img src="{{ asset($perfume->image_url) }}"
                     class="card-img-top product-image"
                     alt="{{ $perfume->name }}">

                <div class="card-body text-center">
                    <h4 class="product-name">{{ $perfume->name }}</h4>
                    <h5 class="product-price mb-3">
                        Rp {{ number_format($perfume->price, 0, ',', '.') }}
                    </h5>
                    <a href="{{ route('produk.detail', ['id' => $perfume->id]) }}"
                       class="btn btn-dark w-100">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <p class="text-center">Belum ada produk parfum.</p>
        </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $perfumes->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection