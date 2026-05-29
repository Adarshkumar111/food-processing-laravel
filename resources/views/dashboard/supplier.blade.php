@extends('layouts.portal')

@section('title', 'Supplier Dashboard - FoodSync')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Supplier Dashboard</h1>
        <p class="page-description">Welcome back! Manage your supplied farm raw materials below.</p>
    </div>
</div>

<!-- Stats Grid -->
<div class="dashboard-grid">
    <div class="stats-card">
        <div class="stats-icon-wrapper stats-icon-supplier">
            <i class="fa-solid fa-parachute-box"></i>
        </div>
        <div class="stats-info">
            <span class="stats-label">Total Supplies</span>
            <span class="stats-value">{{ $totalSupplies }} batches</span>
        </div>
    </div>

    <div class="stats-card">
        <div class="stats-icon-wrapper stats-icon-supplier">
            <i class="fa-solid fa-weight-hanging"></i>
        </div>
        <div class="stats-info">
            <span class="stats-label">Total Quantity Supplied</span>
            <span class="stats-value">{{ number_format($totalQuantity, 1) }} units</span>
        </div>
    </div>
</div>

<!-- History ledger -->
<div class="panel">
    <div class="panel-header">
        <h2 class="panel-title"><i class="fa-solid fa-clock-rotate-left" style="margin-right: 8px; color: var(--accent-supplier);"></i> Your Raw Materials Ledgers</h2>
        <a href="{{ route('supplier.materials') }}" class="btn btn-primary" style="padding: 8px 16px; font-size: 13px; width: auto;">
            <i class="fa-solid fa-plus" style="margin-right: 6px;"></i> Add Raw Material
        </a>
    </div>

    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Material Name</th>
                    <th>Supplied Quantity</th>
                    <th>Supply Date</th>
                    <th>Logged At</th>
                </tr>
            </thead>
            <tbody>
                @forelse($materials as $mat)
                    <tr>
                        <td style="font-weight: 600; color: white;">{{ $mat->name }}</td>
                        <td style="color: var(--accent-supplier); font-weight: 600;">{{ $mat->quantity }} units</td>
                        <td style="color: var(--text-secondary);">{{ $mat->date }}</td>
                        <td style="color: var(--text-secondary); font-size: 13px;">{{ $mat->created_at->format('M d, Y h:i A') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--text-secondary); padding: 30px;">
                            You haven't supplied any raw materials yet. Click "Add Raw Material" to get started!
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
