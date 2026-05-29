<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Food Processing Portal')</title>
    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="app-container">
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="sidebar-logo">
                <i class="fa-solid fa-wheat-awn"></i> FoodSync
            </div>
            
            <nav class="sidebar-nav">
                @auth
                    <!-- All Roles get Dashboard Link -->
                    <a href="{{ route('dashboard') }}" class="nav-link {{ Route::is('dashboard') ? 'active active-'.Auth::user()->role : '' }}">
                        <i class="fa-solid fa-chart-pie"></i>
                        <span>Dashboard</span>
                    </a>

                    <!-- Admin Only Links -->
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.processing') }}" class="nav-link {{ Route::is('admin.processing') ? 'active active-admin' : '' }}">
                            <i class="fa-solid fa-gears"></i>
                            <span>Food Processing</span>
                        </a>
                        <a href="{{ route('admin.products') }}" class="nav-link {{ Route::is('admin.products') ? 'active active-admin' : '' }}">
                            <i class="fa-solid fa-boxes-stacked"></i>
                            <span>Product Management</span>
                        </a>
                        <a href="{{ route('admin.orders') }}" class="nav-link {{ Route::is('admin.orders') ? 'active active-admin' : '' }}">
                            <i class="fa-solid fa-receipt"></i>
                            <span>Order Management</span>
                        </a>
                    @endif

                    <!-- Supplier Only Links -->
                    @if(Auth::user()->role === 'supplier')
                        <a href="{{ route('supplier.materials') }}" class="nav-link {{ Route::is('supplier.materials') ? 'active active-supplier' : '' }}">
                            <i class="fa-solid fa-parachute-box"></i>
                            <span>Raw Materials</span>
                        </a>
                    @endif

                    <!-- Buyer Only Links -->
                    @if(Auth::user()->role === 'buyer')
                        <a href="{{ route('buyer.products') }}" class="nav-link {{ Route::is('buyer.products') ? 'active active-buyer' : '' }}">
                            <i class="fa-solid fa-store"></i>
                            <span>Browse Shop</span>
                        </a>
                        <a href="{{ route('buyer.orders') }}" class="nav-link {{ Route::is('buyer.orders') ? 'active active-buyer' : '' }}">
                            <i class="fa-solid fa-history"></i>
                            <span>Order History</span>
                        </a>
                    @endif
                @endauth
            </nav>

            <div class="sidebar-footer">
                @auth
                    <div class="user-badge">
                        <div class="user-avatar">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="user-info">
                            <div class="user-name" title="{{ Auth::user()->name }}">{{ Auth::user()->name }}</div>
                            <div class="user-role">{{ Auth::user()->role }}</div>
                        </div>
                    </div>
                    
                    <form action="{{ route('logout') }}" method="POST" style="width: 100%;">
                        @csrf
                        <button type="submit" class="btn btn-secondary" style="padding: 8px 12px; font-size: 13px;">
                            <i class="fa-solid fa-right-from-bracket"></i> <span style="margin-left: 8px;">Logout</span>
                        </button>
                    </form>
                @endauth
            </div>
        </aside>

        <!-- Main Workspace Area -->
        <main class="main-content">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
