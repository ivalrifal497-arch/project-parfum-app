<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Panel') - Parfumé Atelier</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- DataTables Bootstrap 5 CSS -->
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f5f7;
            color: #1f2328;
            overflow-x: hidden;
        }
        .topbar {
            background-color: #111315;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            min-height: 60px;
        }
        .sidebar {
            width: 240px;
            min-height: calc(100vh - 60px);
            background-color: #181b1f;
            color: #e9ecef;
            flex-shrink: 0;
        }
        .sidebar .menu-title {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #9aa0a6;
            padding: 20px 20px 8px;
            font-weight: 700;
        }
        .sidebar a {
            display: block;
            color: #d0d5dd;
            text-decoration: none;
            padding: 10px 20px;
            font-size: 0.92rem;
            border-left: 3px solid transparent;
            transition: all 0.18s ease;
        }
        .sidebar a:hover {
            background-color: rgba(255, 255, 255, 0.06);
            color: #ffffff;
        }
        .sidebar a.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            font-weight: 600;
            border-left-color: #ffffff;
        }
        .main-content {
            flex-grow: 1;
            padding: 28px 32px;
        }
        .atelier-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
        }
    </style>
</head>
<body>

    <!-- Topbar -->
    <nav class="navbar topbar px-4">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <a class="navbar-brand fw-bold text-white m-0" href="{{ route('admin.dashboard') }}">
                PARFUMÉ <span class="fw-normal text-secondary fs-6">| ADMIN</span>
            </a>

            <div class="d-flex align-items-center gap-3">
                <span class="text-light small d-none d-md-inline">
                    {{ session('admin_name', 'Admin') }}
                </span>

                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm fw-semibold">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Wrapper Sidebar + Konten -->
    <div class="d-flex">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="menu-title">Admin Menu</div>
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>
            <a href="{{ route('admin.produk.index') }}" class="{{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
                Data Produk
            </a>
            <a href="{{ route('admin.articles.index') }}" class="{{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                Data Artikel
            </a>
            <a href="{{ route('admin.company-profile.edit') }}" class="{{ request()->routeIs('admin.company-profile.*') ? 'active' : '' }}">
                Profil Perusahaan
            </a>
            <a href="{{ route('admin.galleries.index') }}" class="{{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
                Data Galeri
            </a>
        </aside>

        <!-- Konten Utama -->
        <main class="main-content">
            @yield('content')
        </main>
    </div>

    <!-- jQuery, Bootstrap JS & DataTables -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function () {
            if ($('#dataTable').length) {
                $('#dataTable').DataTable();
            }
        });
    </script>
</body>
</html>