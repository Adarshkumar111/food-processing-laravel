@extends('layouts.portal')

@section('title', 'Manage Orders - FoodSync')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Order Management</h1>
        <p class="page-description">Review buyer requests and update their dispatch status.</p>
    </div>
</div>

<div class="panel">
    <h2 class="panel-title" style="margin-bottom: 20px;"><i class="fa-solid fa-list-check" style="margin-right: 8px; color: var(--accent-admin);"></i> Active Customer Orders</h2>
    
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer (Buyer)</th>
                    <th>Ordered Items</th>
                    <th>Consolidated Bill</th>
                    <th>Status</th>
                    <th>Fulfillment Control</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td style="font-weight: 600; color: white;">#ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            <div style="font-weight: 500; color: white;">{{ $order->buyer->name }}</div>
                            <div style="font-size: 12px; color: var(--text-secondary);">{{ $order->buyer->email }}</div>
                        </td>
                        <td>
                            <ul style="list-style: none; padding-left: 0; display: flex; flex-direction: column; gap: 4px;">
                                @foreach($order->items as $item)
                                    <li style="font-size: 13px; color: var(--text-primary);">
                                        <i class="fa-solid fa-circle-chevron-right" style="color: var(--accent-admin); margin-right: 6px; font-size: 10px;"></i>
                                        {{ $item->product->name }} <span style="color: var(--text-secondary);">(x{{ $item->quantity }} @ ${{ number_format($item->price, 2) }})</span>
                                    </li>
                                @endforeach
                            </ul>
                        </td>
                        <td style="color: #22d3ee; font-weight: 700; font-size: 16px;">
                            ${{ number_format($order->total_price, 2) }}
                        </td>
                        <td>
                            <span class="badge badge-{{ $order->status }}">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td>
                            <!-- Status Toggle -->
                            <form action="{{ route('admin.orders.status') }}" method="POST" style="display: flex; gap: 6px;">
                                @csrf
                                <input type="hidden" name="id" value="{{ $order->id }}">
                                <select name="status" class="form-control" style="width: auto; padding: 6px 10px; font-size: 13px; height: 32px;" onchange="this.form.submit()">
                                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--text-secondary); padding: 30px;">No buyer orders logged in the system yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
