<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ \App\Models\Setting::get('restaurant_name', 'Zaiqa Markaz') }} | POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --zaiqa-dark: #0a0a0a;
            --zaiqa-sidebar: #111111;
            --zaiqa-orange: #ff6600;
            --zaiqa-silver: #c0c0c0;
            --zaiqa-accent: #222222;
            --zaiqa-card: #151515;
            --zaiqa-border: #2a2a2a;
        }
        body {
            background-color: var(--zaiqa-dark);
            color: var(--zaiqa-silver);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            letter-spacing: -0.01em;
        }
        .sidebar {
            min-height: 100vh;
            background-color: var(--zaiqa-sidebar);
            border-right: 1px solid var(--zaiqa-border);
            box-shadow: 10px 0 30px rgba(0,0,0,0.5);
            transition: all 0.3s;
        }
        .sidebar .nav-link {
            color: var(--zaiqa-silver);
            padding: 1rem 1.8rem;
            margin: 0.2rem 1rem;
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            opacity: 0.7;
        }
        .sidebar .nav-link:hover {
            color: white;
            background-color: var(--zaiqa-accent);
            opacity: 1;
            transform: translateX(5px);
        }
        .sidebar .nav-link.active {
            color: white;
            background-color: var(--zaiqa-orange);
            box-shadow: 0 4px 15px rgba(255, 102, 0, 0.3);
            opacity: 1;
        }
        .main-content { padding: 40px; }
        .card {
            background-color: var(--zaiqa-card) !important;
            border: 1px solid var(--zaiqa-border) !important;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.4);
            overflow: hidden;
            color: white !important;
        }
        .card-body {
            background-color: transparent !important;
            color: white !important;
        }
        .card-title, .card-text, .h1, .h2, .h3, .h4, .h5, .h6, h1, h2, h3, h4, h5, h6 {
            color: white !important;
        }
        .menu-item-card .card-title {
            color: white !important;
            font-weight: 600;
        }
        .menu-item-card .card-text {
            color: #00aaff !important; /* Brighter blue for price */
            font-weight: 700;
        }
        .form-label {
            color: white !important;
            font-weight: 600;
            opacity: 1 !important;
        }
        .text-muted {
            color: #bbb !important;
        }
        .card-header {
            background-color: rgba(255,255,255,0.03);
            border-bottom: 1px solid var(--zaiqa-border);
            padding: 1.5rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 0.9rem;
        }
        .logo-container {
            padding: 3rem 2rem;
            text-align: center;
        }
        .logo-placeholder {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: radial-gradient(circle, #1a1a1a 0%, #000 100%);
            border: 2px solid #555;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 0 0 4px #111, 0 0 0 6px #444, 0 0 30px rgba(255, 102, 0, 0.2);
            position: relative;
            overflow: hidden;
        }
        .logo-placeholder::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
            transform: rotate(45deg);
            animation: shine 3s infinite;
        }
        @keyframes shine {
            0% { left: -100%; }
            100% { left: 100%; }
        }
        .table { 
            color: white !important;
            background-color: transparent !important;
            --bs-table-bg: transparent !important;
            --bs-table-accent-bg: transparent !important;
            --bs-table-striped-bg: transparent !important;
            --bs-table-hover-bg: rgba(255, 255, 255, 0.05) !important;
            --bs-table-color: white !important;
            --bs-table-border-color: var(--zaiqa-border) !important;
            border-color: var(--zaiqa-border) !important;
            margin-bottom: 0;
        }
        .table thead th { 
            background-color: #1a1a1a !important;
            color: var(--zaiqa-orange) !important;
            border-bottom: 2px solid var(--zaiqa-orange) !important;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            font-weight: 700;
            padding: 1.2rem;
        }
        .table tr, .table td, .table th { 
            background-color: transparent !important;
            border-bottom: 1px solid var(--zaiqa-border) !important; 
            padding: 1.2rem; 
            vertical-align: middle; 
            color: white !important;
        }
        .table-responsive {
            background-color: transparent !important;
            border: none !important;
        }
        table, thead, tbody, tfoot, tr, td, th {
            background-color: transparent !important;
            color: white !important;
        }
        .table-hover tbody tr:hover td, .table-hover tbody tr:hover th {
            background-color: rgba(255, 255, 255, 0.05) !important;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--zaiqa-orange), #ff8533);
            border: none;
            padding: 0.8rem 2rem;
            border-radius: 12px;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(255, 102, 0, 0.3);
            transition: all 0.3s;
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(255, 102, 0, 0.4); }
        .form-control, .form-select {
            background-color: #1a1a1a;
            border: 1px solid var(--zaiqa-border);
            color: white;
            padding: 0.8rem 1.2rem;
            border-radius: 10px;
        }
        .form-control:focus { background-color: #222; border-color: var(--zaiqa-orange); box-shadow: 0 0 0 4px rgba(255, 102, 0, 0.15); color: white; }
    </style>
    @yield('styles')
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse px-0">
                <div class="position-sticky">
                    <div class="logo-container">
                        @if(file_exists(public_path('images/logo.png')))
                            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="img-fluid mb-3" style="max-height: 120px; filter: drop-shadow(0 0 15px rgba(255,102,0,0.4));">
                        @else
                            <div class="logo-placeholder">
                                <i class="bi bi-fire text-warning fs-1"></i>
                            </div>
                        @endif
                        <h4 class="mb-0 text-white fw-bold" style="letter-spacing: 2px; font-size: 1.2rem;">{{ strtoupper(\App\Models\Setting::get('restaurant_name', 'Zaiqa Markaz')) }}</h4>
                        <p class="text-muted small mt-2 mb-0" style="letter-spacing: 1px;">MANAGEMENT SYSTEM</p>
                    </div>
                    <ul class="nav flex-column">
                        @if(!auth()->user()->isShopBoy())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                                </a>
                            </li>
                        @endif

                        @if(auth()->user()->isShopBoy())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('pos.*') ? 'active' : '' }}" href="{{ route('pos.index') }}">
                                    <i class="bi bi-cart me-2"></i> POS (New Order)
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">
                                    <i class="bi bi-receipt me-2"></i> Orders
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}" href="{{ route('expenses.index') }}">
                                    <i class="bi bi-cash-coin me-2"></i> Expenses
                                </a>
                            </li>
                        @endif

                        @if(auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                                    <i class="bi bi-people me-2"></i> User Management
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">
                                    <i class="bi bi-receipt me-2"></i> Orders
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                                    <i class="bi bi-tags me-2"></i> Categories
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('menu-items.*') ? 'active' : '' }}" href="{{ route('menu-items.index') }}">
                                    <i class="bi bi-menu-button-wide me-2"></i> Menu Items
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('ingredients.*') ? 'active' : '' }}" href="{{ route('ingredients.index') }}">
                                    <i class="bi bi-box me-2"></i> Inventory
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}" href="{{ route('expenses.index') }}">
                                    <i class="bi bi-cash-coin me-2"></i> Expenses
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                                    <i class="bi bi-graph-up me-2"></i> Reports
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.index') }}">
                                    <i class="bi bi-gear me-2"></i> Settings
                                </a>
                            </li>
                        @endif

                        @if(auth()->user()->isStakeholder())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                                    <i class="bi bi-graph-up me-2"></i> Reports
                                </a>
                            </li>
                        @endif

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.index') }}">
                                <i class="bi bi-person-circle me-2"></i> My Profile
                            </a>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-4 border-bottom border-secondary">
                    <h1 class="h2 fw-bold text-white">@yield('title')</h1>
                    <button class="btn btn-dark d-md-none" type="button" data-bs-toggle="collapse" data-bs-target=".sidebar">
                        <i class="bi bi-list"></i> Menu
                    </button>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
