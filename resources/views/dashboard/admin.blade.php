@extends('layouts.portal')

@section('title', 'Admin Dashboard - FoodSync')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Admin Dashboard</h1>
        <p class="page-description">Food Processing Portal Administration Console</p>
    </div>
</div>

<!-- Stats Grid -->
<div class="dashboard-grid">
    <div class="stats-card">
        <div class="stats-icon-wrapper stats-icon-admin">
            <i class="fa-solid fa-cookie-bite"></i>
        </div>
        <div class="stats-info">
            <span class="stats-label">Total Products</span>
            <span class="stats-value">{{ $totalProducts }}</span>
        </div>
    </div>

    <div class="stats-card">
        <div class="stats-icon-wrapper stats-icon-buyer">
            <i class="fa-solid fa-cart-shopping"></i>
        </div>
        <div class="stats-info">
            <span class="stats-label">Total Orders</span>
            <span class="stats-value">{{ $totalOrders }}</span>
        </div>
    </div>

    <div class="stats-card">
        <div class="stats-icon-wrapper stats-icon-supplier">
            <i class="fa-solid fa-people-carry-box"></i>
        </div>
        <div class="stats-info">
            <span class="stats-label">Total Suppliers</span>
            <span class="stats-value">{{ $totalSuppliers }}</span>
        </div>
    </div>

    <div class="stats-card">
        <div class="stats-icon-wrapper stats-icon-admin">
            <i class="fa-solid fa-warehouse"></i>
        </div>
        <div class="stats-info">
            <span class="stats-label">Stock Available</span>
            <span class="stats-value">{{ number_format($stockAvailable) }} items</span>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(450px, 1fr)); gap: 24px;">
    <!-- Recent Materials Supplied -->
    <div class="panel">
        <div class="panel-header">
            <h2 class="panel-title"><i class="fa-solid fa-parachute-box" style="margin-right: 8px; color: var(--accent-supplier);"></i> Recent Supplied Raw Materials</h2>
            <a href="{{ route('admin.processing') }}" class="btn btn-secondary" style="padding: 6px 12px; font-size: 12px; width: auto;">Go to Processing</a>
        </div>
        
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Material</th>
                        <th>Supplier</th>
                        <th>Quantity</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentMaterials as $mat)
                        <tr>
                            <td style="font-weight: 600; color: white;">{{ $mat->name }}</td>
                            <td>{{ $mat->supplier->name }}</td>
                            <td style="color: var(--accent-supplier); font-weight: 500;">{{ $mat->quantity }}</td>
                            <td style="color: var(--text-secondary);">{{ $mat->date }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--text-secondary);">No raw materials supplied yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Buyer Orders -->
    <div class="panel">
        <div class="panel-header">
            <h2 class="panel-title"><i class="fa-solid fa-receipt" style="margin-right: 8px; color: var(--accent-buyer);"></i> Recent Orders</h2>
            <a href="{{ route('admin.orders') }}" class="btn btn-secondary" style="padding: 6px 12px; font-size: 12px; width: auto;">Manage Orders</a>
        </div>
        
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Buyer</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                        <tr>
                            <td style="font-weight: 600; color: white;">#ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $order->buyer->name }}</td>
                            <td style="color: #22d3ee; font-weight: 600;">${{ number_format($order->total_price, 2) }}</td>
                            <td>
                                <span class="badge badge-{{ $order->status }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--text-secondary);">No orders received yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
