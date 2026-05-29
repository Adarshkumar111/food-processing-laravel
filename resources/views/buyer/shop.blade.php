@extends('layouts.portal')

@section('title', 'Browse Storefront - FoodSync')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Processed Food Storefront</h1>
        <p class="page-description">Purchase premium, freshly processed, and packaged organic food items.</p>
    </div>
</div>

<div class="catalog-grid">
    @forelse($products as $prod)
        <div class="product-card">
            <div class="product-img-wrapper">
                <!-- Fun visual icon depending on item name -->
                @if(stripos($prod->name, 'cheese') !== false)
                    <i class="fa-solid fa-cheese product-img-placeholder" style="color: #fbbf24;"></i>
                @elseif(stripos($prod->name, 'flour') !== false || stripos($prod->name, 'wheat') !== false)
                    <i class="fa-solid fa-wheat-awn product-img-placeholder" style="color: #fcd34d;"></i>
                @elseif(stripos($prod->name, 'juice') !== false)
                    <i class="fa-solid fa-wine-glass product-img-placeholder" style="color: #f87171;"></i>
                @else
                    <i class="fa-solid fa-bowl-food product-img-placeholder" style="color: #38bdf8;"></i>
                @endif

                <div class="product-badge-stock">
                    @if($prod->stock > 0)
                        <span class="badge badge-completed" style="background: rgba(16, 185, 129, 0.25);">Stock: {{ $prod->stock }}</span>
                    @else
                        <span class="badge badge-pending" style="background: rgba(239, 68, 68, 0.25); color: var(--danger);">Out of Stock</span>
                    @endif
                </div>
            </div>

            <div class="product-body">
                <h3 class="product-name">{{ $prod->name }}</h3>
                <p class="product-desc">
                    High quality food processed by expert engineers in a clinical facility. Packaged in a robust <strong>{{ $prod->packaging_type }}</strong>.
                </p>
                
                <div class="product-footer">
                    <span class="product-price">${{ number_format($prod->price, 2) }}</span>
                    
                    @if($prod->stock > 0)
                        <!-- Buy Action Form -->
                        <form action="{{ route('buyer.orders.place') }}" method="POST" style="display: flex; gap: 6px; align-items: center;">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $prod->id }}">
                            <input type="number" name="quantity" class="form-control" style="width: 55px; padding: 6px; font-size: 13px; text-align: center;" value="1" min="1" max="{{ $prod->stock }}" required>
                            <button type="submit" class="btn btn-primary" style="padding: 8px 12px; font-size: 13px; width: auto; background: linear-gradient(135deg, #06b6d4, #0891b2); box-shadow: 0 4px 10px rgba(6, 182, 212, 0.3);">
                                <i class="fa-solid fa-bag-shopping"></i> Buy
                            </button>
                        </form>
                    @else
                        <button class="btn btn-secondary" style="padding: 8px 12px; font-size: 13px; width: auto;" disabled>
                            <i class="fa-solid fa-ban"></i> Unavailable
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="panel" style="grid-column: 1 / -1; text-align: center; padding: 40px;">
            <i class="fa-solid fa-store-slash" style="font-size: 40px; color: var(--text-secondary); margin-bottom: 16px;"></i>
            <h3 style="margin-bottom: 8px;">No Products Found</h3>
            <p style="color: var(--text-secondary);">Ask the Administrator to process raw materials into food items!</p>
        </div>
    @endforelse
</div>
@endsection
