<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            background: #343a40;
            height: 100vh;
            transition: all 0.3s ease;
            width: 240px;
            position: fixed;
            left: 0;
            top: 0;
            padding: 1rem;
            overflow: hidden; /* ⬅ mencegah elemen keluar */
            z-index: 100;
        }

        .sidebar.collapsed {
            width: 60px; /* kecil saat collapse */
        }

        .sidebar .nav-link {
            color: #fff;
            font-weight: 500;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            transition: all 0.3s ease;
            padding: 0.6rem 0.8rem;
            border-radius: 6px;
        }

        /* warna menu aktif */
        .sidebar .nav-link.active {
            background: #495057;
            border-radius: 6px;
            width: 100%; /* pastikan sesuai sidebar */
            display: flex;
            align-items: center;
        }

        /* saat sidebar collapse, ubah padding & center icon */
        .sidebar.collapsed .nav-link {
            justify-content: center;
            padding: 0.6rem;
        }

        .sidebar.collapsed .nav-link.active {
            width: 100%; /* tetap di dalam sidebar */
            background: #495057;
            justify-content: center;
        }

        .sidebar .toggle-btn {
            cursor: pointer;
            color: #fff;
            text-align: center;
            margin-bottom: 1.5rem;
            font-size: 1.2rem;
        }

        .sidebar.collapsed .toggle-btn {
            font-size: 1.5rem;
        }

        .sidebar.collapsed .nav-link span {
            display: none;
        }

        /* Logout button */
        .sidebar .logout-btn {
            width: 100%;
            transition: width 0.3s, padding 0.3s;
        }

        .sidebar.collapsed .logout-btn {
            width: 40px;
            padding: 0.25rem;
            text-align: center;
        }

        .sidebar.collapsed .logout-btn span {
            display: none;
        }

        /* Main content */
        .main-content {
            transition: all 0.3s ease;
            margin-left: 240px;
            padding: 2rem;
            width: calc(100% - 240px);
        }

        .sidebar.collapsed ~ .main-content {
            margin-left: 60px;
            width: calc(100% - 60px);
        }

        .card-stat {
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="toggle-btn mb-4">
        <i class="fa fa-bars" id="sidebarToggle"></i>
    </div>
    <ul class="nav flex-column">
        <li class="nav-item mb-2">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <i class="fa fa-home me-2"></i> <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="{{ route('users.index') }}" class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}">
                <i class="fa fa-users me-2"></i> <span>Users</span>
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="{{ route('products.index') }}" class="nav-link {{ request()->is('admin/products*') ? 'active' : '' }}">
                <i class="fa fa-box me-2"></i> <span>Produk</span>
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="#" class="nav-link">
                <i class="fa fa-shopping-cart me-2"></i> <span>Pesanan</span>
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="{{ route('register') }}" class="nav-link {{ request()->is('register') ? 'active' : '' }}">
                <i class="fa fa-user-plus me-2"></i> <span>Register Admin</span>
            </a>
        </li>
        <li class="nav-item mt-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-danger logout-btn d-flex align-items-center justify-content-center">
                    <i class="fa fa-sign-out-alt"></i> <span class="ms-2">Logout</span>
                </button>
            </form>
        </li>
    </ul>
</div>

<!-- Main Content -->
<div class="main-content" id="main-content">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('sidebarToggle');

    toggleBtn.addEventListener('click', () => {
        sidebar.classList.toggle('collapsed');
    });
</script>

@yield('scripts')
</body>
</html>
