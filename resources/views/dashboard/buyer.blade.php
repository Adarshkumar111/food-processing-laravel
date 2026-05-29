@extends('layouts.portal')

@section('title', 'Buyer Dashboard - FoodSync')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Buyer Dashboard</h1>
        <p class="page-description">Welcome! Browse our premium processed organic food products below.</p>
    </div>
</div>

<!-- Stats Grid -->
<div class="dashboard-grid">
    <div class="stats-card">
        <div class="stats-icon-wrapper stats-icon-buyer">
            <i class="fa-solid fa-cart-shopping"></i>
        </div>
        <div class="stats-info">
            <span class="stats-label">Orders Placed</span>
            <span class="stats-value">{{ $totalOrders }} orders</span>
        </div>
    </div>

    <div class="stats-card">
        <div class="stats-icon-wrapper stats-icon-buyer">
            <i class="fa-solid fa-hand-holding-dollar"></i>
        </div>
        <div class="stats-info">
            <span class="stats-label">Total Spent</span>
            <span class="stats-value" style="color: #22d3ee;">${{ number_format($totalSpent, 2) }}</span>
        </div>
    </div>
</div>

<!-- Purchase History -->
<div class="panel">
    <div class="panel-header">
        <h2 class="panel-title"><i class="fa-solid fa-clock-rotate-left" style="margin-right: 8px; color: var(--accent-buyer);"></i> Your Order Ledgers</h2>
        <a href="{{ route('buyer.products') }}" class="btn btn-primary" style="padding: 8px 16px; font-size: 13px; width: auto;">
            <i class="fa-solid fa-store" style="margin-right: 6px;"></i> Go to Shop
        </a>
    </div>

    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Subtotal Price</th>
                    <th>Order Status</th>
                    <th>Placed Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $ord)
                    <tr>
                        <td style="font-weight: 600; color: white;">#ORD-{{ str_pad($ord->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td style="color: #22d3ee; font-weight: 600;">${{ number_format($ord->total_price, 2) }}</td>
                        <td>
                            <span class="badge badge-{{ $ord->status }}">
                                {{ $ord->status }}
                            </span>
                        </td>
                        <td style="color: var(--text-secondary);">{{ $ord->created_at->format('M d, Y h:i A') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--text-secondary); padding: 30px;">
                            You haven't placed any orders yet. Visit the "Browse Shop" page to buy items!
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
