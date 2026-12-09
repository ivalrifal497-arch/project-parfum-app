@extends('layouts.admin')

@section('title', 'Profil Perusahaan')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Profil Perusahaan</h2>
        <p class="text-muted small mb-0">Kelola informasi utama dan identitas Parfumé Atelier.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
    @endif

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
        <form action="{{ route('admin.company-profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label">Nama Perusahaan / Brand</label>
                    <input type="text" name="name" id="name" class="form-control"
                           value="{{ old('name', $profile->name) }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="tagline" class="form-label">Tagline / Slogan</label>
                    <input type="text" name="tagline" id="tagline" class="form-control"
                           value="{{ old('tagline', $profile->tagline) }}">
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi Perusahaan</label>
                <textarea name="description" id="description" rows="4" class="form-control">{{ old('description', $profile->description) }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="vision" class="form-label">Visi</label>
                    <textarea name="vision" id="vision" rows="3" class="form-control">{{ old('vision', $profile->vision) }}</textarea>
                </div>

                <div class="col-md-6 mb-3">
                    <label for="mission" class="form-label">Misi</label>
                    <textarea name="mission" id="mission" rows="3" class="form-control">{{ old('mission', $profile->mission) }}</textarea>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" class="form-control"
                           value="{{ old('email', $profile->email) }}">
                </div>

                <div class="col-md-6 mb-3">
                    <label for="phone" class="form-label">Telepon / WhatsApp</label>
                    <input type="text" name="phone" id="phone" class="form-control"
                           value="{{ old('phone', $profile->phone) }}">
                </div>
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Alamat</label>
                <textarea name="address" id="address" rows="2" class="form-control">{{ old('address', $profile->address) }}</textarea>
            </div>

            <div class="mb-4">
                <label for="logo" class="form-label">Logo Perusahaan (Opsional, max 2MB)</label>
                <input type="file" name="logo" id="logo" class="form-control" accept="image/*">
                @if ($profile->logo)
                    <div class="mt-2">
                        <img src="{{ asset('storage/' . $profile->logo) }}"
                             alt="{{ $profile->name }}"
                             style="height: 64px; object-fit: contain;"
                             class="border rounded p-1">
                    </div>
                @endif
            </div>

            <button type="submit" class="btn btn-dark px-4">Simpan Profil</button>
        </form>
    </div>
@endsection