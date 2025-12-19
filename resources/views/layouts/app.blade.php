<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Vending Food')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f8fafc;
            min-height: 100vh;
            color: #1e293b;
            line-height: 1.6;
        }

        /* Navbar */
        .navbar {
            background: #ffffff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0f172a;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            letter-spacing: -0.025em;
        }

        .navbar-brand:hover {
            color: #3b82f6;
        }

        .navbar-menu {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .navbar-menu a {
            color: #64748b;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }

        .navbar-menu a:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        .navbar-user {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .navbar-user span {
            color: #64748b;
            font-size: 0.9rem;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.625rem 1.25rem;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 0.875rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-primary {
            background: #0f172a;
            color: white;
        }

        .btn-primary:hover {
            background: #1e293b;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        .btn-success {
            background: #10b981;
            color: white;
        }

        .btn-success:hover {
            background: #059669;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Cards */
        .card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        }

        .card-header {
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 1rem;
            margin-bottom: 1rem;
        }

        .card-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: #0f172a;
        }

        /* Alerts */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.9rem;
        }

        .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        /* Forms */
        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            font-size: 0.875rem;
            color: #374151;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #1e293b;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-control::placeholder {
            color: #94a3b8;
        }

        .form-error {
            color: #dc2626;
            font-size: 0.8rem;
            margin-top: 0.375rem;
        }

        /* Tables */
        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #f1f5f9;
        }

        th {
            background: #f8fafc;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.05em;
        }

        tr:hover {
            background: #fafbfc;
        }

        /* Badges */
        .badge {
            display: inline-flex;
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .badge-success {
            background: #ecfdf5;
            color: #065f46;
        }

        .badge-warning {
            background: #fffbeb;
            color: #92400e;
        }

        .badge-danger {
            background: #fef2f2;
            color: #991b1b;
        }

        /* Pagination */
        .pagination {
            display: flex;
            gap: 0.375rem;
            justify-content: center;
            margin-top: 2rem;
        }

        .pagination a,
        .pagination span {
            padding: 0.5rem 0.875rem;
            border-radius: 8px;
            background: #f8fafc;
            color: #64748b;
            text-decoration: none;
            font-size: 0.875rem;
            transition: all 0.2s ease;
            border: 1px solid #e2e8f0;
        }

        .pagination a:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        .pagination .active {
            background: #0f172a;
            color: white;
            border-color: #0f172a;
        }

        /* Page Title */
        .page-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.025em;
            margin-bottom: 0.5rem;
        }

        /* Utility Classes */
        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .text-muted {
            color: #64748b;
        }

        .mt-4 {
            margin-top: 1rem;
        }

        .mb-4 {
            margin-bottom: 1rem;
        }

        .flex {
            display: flex;
        }

        .items-center {
            align-items: center;
        }

        .justify-between {
            justify-content: space-between;
        }

        .gap-2 {
            gap: 0.5rem;
        }

        .gap-4 {
            gap: 1rem;
        }

        /* Food Card Grid */
        .food-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .food-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .food-card:hover {
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            transform: translateY(-4px);
        }

        .food-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        }

        .food-content {
            padding: 1.25rem;
        }

        .food-name {
            font-size: 1.125rem;
            font-weight: 600;
            color: #0f172a;
            margin-bottom: 0.5rem;
        }

        .food-price {
            font-size: 1.25rem;
            font-weight: 700;
            color: #10b981;
        }

        /* Stats Card */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .stat-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: #0f172a;
        }

        .stat-label {
            font-size: 0.875rem;
            color: #64748b;
        }

        /* Order Summary Bar */
        .order-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            padding: 1rem 2rem;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.08);
            z-index: 100;
        }

        /* Success Page */
        .success-icon {
            width: 80px;
            height: 80px;
            background: #ecfdf5;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin: 0 auto 1.5rem;
        }

        /* Mobile Menu Toggle */
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0.5rem;
        }

        /* ============================================
           RESPONSIVE DESIGN - Mobile First
           ============================================ */

        /* Extra Small Devices (iPhone SE, small phones) */
        @media (max-width: 375px) {
            .container {
                padding: 1rem;
            }

            .navbar {
                padding: 0.75rem 1rem;
            }

            .navbar-brand {
                font-size: 1.2rem;
            }

            .page-title {
                font-size: 1.25rem;
            }

            .card {
                padding: 1rem;
                border-radius: 12px;
            }

            .btn {
                padding: 0.5rem 0.875rem;
                font-size: 0.8rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 0.75rem;
            }

            .stat-card {
                padding: 1rem;
            }

            .stat-value {
                font-size: 1.25rem;
            }

            .food-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .food-image {
                height: 160px;
            }

            .food-content {
                padding: 1rem;
            }

            .food-name {
                font-size: 1rem;
            }

            .food-price {
                font-size: 1rem;
            }
        }

        /* Small Devices (iPhone, Android phones) */
        @media (max-width: 576px) {
            .container {
                padding: 1rem;
            }

            .navbar {
                padding: 0.75rem 1rem;
                flex-wrap: wrap;
            }

            .navbar-brand {
                font-size: 1.25rem;
            }

            .menu-toggle {
                display: block;
            }

            .navbar-menu {
                display: none;
                width: 100%;
                flex-direction: column;
                gap: 0;
                padding-top: 1rem;
                order: 3;
            }

            .navbar-menu.active {
                display: flex;
            }

            .navbar-menu a {
                padding: 0.75rem;
                border-radius: 0;
                border-bottom: 1px solid #f1f5f9;
            }

            .navbar-user {
                gap: 0.5rem;
            }

            .navbar-user span {
                display: none;
            }

            .navbar-user .btn {
                padding: 0.5rem 0.75rem;
                font-size: 0.8rem;
            }

            .page-title {
                font-size: 1.5rem;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 0.75rem;
            }

            .stat-card {
                padding: 1rem;
                flex-direction: column;
                text-align: center;
                gap: 0.5rem;
            }

            .stat-icon {
                width: 40px;
                height: 40px;
                font-size: 1.25rem;
            }

            .stat-value {
                font-size: 1.5rem;
            }

            .food-grid {
                grid-template-columns: 1fr;
            }

            .table-container {
                margin: 0 -1rem;
            }

            table {
                font-size: 0.85rem;
            }

            th,
            td {
                padding: 0.75rem 0.5rem;
            }

            .alert {
                padding: 0.75rem 1rem;
                font-size: 0.875rem;
            }
        }

        /* Medium Devices (Tablets - iPad, Android tablets) */
        @media (min-width: 577px) and (max-width: 991px) {
            .container {
                padding: 1.5rem;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .food-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .navbar-menu a {
                padding: 0.5rem 0.75rem;
                font-size: 0.85rem;
            }
        }

        /* Large Devices (Laptops, Desktops) */
        @media (min-width: 992px) {
            .stats-grid {
                grid-template-columns: repeat(4, 1fr);
            }

            .food-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        /* Extra Large Devices */
        @media (min-width: 1200px) {
            .container {
                max-width: 1280px;
            }

            .food-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        /* Touch Device Optimizations */
        @media (hover: none) and (pointer: coarse) {
            .btn {
                min-height: 44px;
                min-width: 44px;
            }

            .food-card:hover {
                transform: none;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            }
        }

        /* Print Styles */
        @media print {

            .navbar,
            .order-bar,
            .guest-cta {
                display: none !important;
            }

            .container {
                max-width: 100%;
                padding: 0;
            }

            .card {
                box-shadow: none;
                border: 1px solid #ccc;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    <nav class="navbar">
        <a href="{{ route('home') }}" class="navbar-brand">
            🍔 Vending Food
        </a>

        <button class="menu-toggle" onclick="toggleMenu()" aria-label="Toggle menu">
            ☰
        </button>

        <div class="navbar-menu" id="navbarMenu">
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a href="{{ route('admin.foods.index') }}">Kelola Makanan</a>
                    <a href="{{ route('admin.orders.index') }}">Laporan Pesanan</a>
                @else
                    <a href="{{ route('menu.index') }}">Menu</a>
                @endif
            @else
                <a href="{{ route('menu.index') }}">Menu</a>
            @endauth
        </div>

        <div class="navbar-user">
            @auth
                <span>Halo, {{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-secondary">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-secondary">Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
            @endauth
        </div>
    </nav>

    <main class="container">
        @if(session('success'))
            <div class="alert alert-success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                ✕ {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <script>
        function toggleMenu() {
            const menu = document.getElementById('navbarMenu');
            menu.classList.toggle('active');
        }
    </script>
    @stack('scripts')
</body>

</html>