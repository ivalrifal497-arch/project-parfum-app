<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Parfumé Atelier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-4">
                    <h4 class="fw-bold text-center mb-1">Login Admin</h4>
                    <p class="text-muted text-center small mb-4">Parfumé Atelier</p>

                    @if (session('success'))
                        <div class="alert alert-success small">{{ session('success') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger small">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email"
                                   name="email"
                                   id="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}"
                                   placeholder="Masukkan email admin"
                                   required
                                   autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password"
                                   name="password"
                                   id="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Masukkan password admin"
                                   required>

                            <div class="p-2 mt-2 rounded bg-light border small text-muted">
                               
                                <div class="mt-1"><strong>Email:</strong> admin@parfume.test</div>
                                <div><strong>Password:</strong> password123</div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-dark w-100">Masuk</button>
                    </form>

                    <div class="text-center mt-3">
                        <a href="{{ route('home') }}" class="text-decoration-none small text-muted">
                            ← Kembali ke Website
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>