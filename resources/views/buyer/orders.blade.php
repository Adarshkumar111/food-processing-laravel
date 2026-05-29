@extends('layouts.portal')

@section('title', 'Your Orders - FoodSync')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Your Purchase History</h1>
        <p class="page-description">Track all orders you have placed and their verification status.</p>
    </div>
</div>

<div class="panel">
    <h2 class="panel-title" style="margin-bottom: 20px;"><i class="fa-solid fa-clock-rotate-left" style="margin-right: 8px; color: var(--accent-buyer);"></i> Placed Order History</h2>
    
    <div class="table-responsive">
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Ordered Products</th>
                    <th>Subtotal Price</th>
                    <th>Order Status</th>
                    <th>Order Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td style="font-weight: 600; color: white;">#ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            <ul style="list-style: none; padding-left: 0; display: flex; flex-direction: column; gap: 4px;">
                                @foreach($order->items as $item)
                                    <li style="font-size: 13px; color: var(--text-primary);">
                                        <i class="fa-solid fa-check" style="color: var(--accent-buyer); margin-right: 6px; font-size: 11px;"></i>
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
                        <td style="color: var(--text-secondary);">
                            {{ $order->created_at->format('M d, Y h:i A') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: var(--text-secondary); padding: 30px;">
                            You haven't placed any orders yet. Visit the storefront shop to browse items!
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
