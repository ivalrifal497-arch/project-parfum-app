@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1>Discover Your Signature Scent</h1>
            <p>
                Temukan parfum elegan yang menggambarkan
                karakter dan kepribadian Anda.
            </p>
            <a href="{{ route('produk') }}" class="btn btn-dark">
                Lihat Koleksi
            </a>
        </div>

        <div class="col-md-6">
            <img
                src="https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&w=900&q=80"
                class="img-fluid rounded"
                alt="Parfum elegan">
        </div>
    </div>
</div>
@endsection