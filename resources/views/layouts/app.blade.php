<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'POS System')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; }
        
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);
            color: #fff;
            padding: 1.5rem 0;
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
        }
        
        .sidebar-brand {
            padding: 0 1.5rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .sidebar-brand h4 {
            margin: 0;
            font-weight: 700;
            font-size: 1.25rem;
            color: #fff;
        }
        
        .sidebar-brand i {
            font-size: 1.75rem;
            color: #93c5fd;
        }
        
        .sidebar .nav {
            flex: 1;
            padding: 0 0.75rem;
        }
        
        .sidebar .nav-item {
            margin-bottom: 0.5rem;
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 0.75rem 1rem;
            border-radius: 8px;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 500;
        }
        
        .sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.15);
            color: #fff;
            transform: translateX(4px);
        }
        
        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.25);
            color: #fff;
            box-shadow: 0 0 0 3px rgba(147, 197, 253, 0.2);
        }
        
        .sidebar-footer {
            padding: 0 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: auto;
        }
        
        .sidebar-user {
            margin-bottom: 1rem;
            padding: 1rem;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
        }
        
        .sidebar-user-name {
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 0.25rem;
        }
        
        .sidebar-user-role {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.7);
        }
        
        .sidebar .btn-logout {
            background-color: rgba(239, 68, 68, 0.2);
            border-color: #f87171;
            color: #fca5a5;
            padding: 0.5rem 0.75rem;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .sidebar .btn-logout:hover {
            background-color: rgba(239, 68, 68, 0.3);
            color: #fff;
        }
        
        .main-content {
            min-height: 100vh;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
                position: relative;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    @auth
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-2 sidebar">
                <div class="sidebar-brand">
                    <i class="bi bi-shop"></i>
                    <h4>Point of Sale</h4>
                </div>
                
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    
                    @if(auth()->user()->isAdmin() || auth()->user()->isSuperadmin())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                            <i class="bi bi-box-seam"></i> Produk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                            <i class="bi bi-tags"></i> Kategori
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                            <i class="bi bi-people"></i> User
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('settings.web.*') ? 'active' : '' }}" href="{{ route('settings.web.edit') }}">
                            <i class="bi bi-gear"></i> Nota Settings
                        </a>
                    </li>
                    @endif
                    
                    @if(auth()->user()->isAdmin() || auth()->user()->isSuperadmin() || auth()->user()->isManager())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.dashboard') }}">
                            <i class="bi bi-graph-up"></i> Laporan
                        </a>
                    </li>
                    @endif
                    
                    @if(auth()->user()->isSuperadmin())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reports.backup*') ? 'active' : '' }}" href="{{ route('reports.backup') }}">
                            <i class="bi bi-database-down"></i> Backup Laporan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('recycle-bin.*') ? 'active' : '' }}" href="{{ route('recycle-bin.users') }}">
                            <i class="bi bi-recycle"></i> Recycle Bin
                        </a>
                    </li>
                    @endif
                    
                    @if(!auth()->user()->isManager())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}" href="{{ route('transactions.index') }}">
                            <i class="bi bi-cart"></i> Transaksi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('transactions.history') ? 'active' : '' }}" href="{{ route('transactions.history') }}">
                            <i class="bi bi-clock-history"></i> Riwayat
                        </a>
                    </li>
                    @endif
                </ul>
                
                <div class="sidebar-footer">
                    <div class="sidebar-user">
                        <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                        @php
                            $roleLabels = [
                                'superadmin' => 'Super Admin',
                                'admin' => 'Admin',
                                'leader_cashier' => 'Leader Kasir',
                                'cashier' => 'Kasir',
                                'manager' => 'Manajer',
                            ];
                        @endphp
                        <!-- <div class="sidebar-user-role">{{ $roleLabels[auth()->user()->role] ?? ucfirst(auth()->user()->role) }}</div> -->
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-logout btn-sm w-100">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </div>
            </nav>
            <main class="col-md-10 main-content p-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    @else
        @yield('content')
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    @stack('scripts')
</body>
</html>
