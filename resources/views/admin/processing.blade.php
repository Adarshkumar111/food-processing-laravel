@extends('layouts.portal')

@section('title', 'Food Processing - FoodSync')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Food Processing Plant</h1>
        <p class="page-description">Transform supplied raw ingredients into high-quality packaged food products.</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(380px, 1fr)); gap: 32px;">
    <!-- Raw Material Processing Form -->
    <div class="panel">
        <h2 class="panel-title" style="margin-bottom: 20px;"><i class="fa-solid fa-gears" style="margin-right: 8px; color: var(--accent-admin);"></i> Run Processing Unit</h2>
        
        <form action="{{ route('admin.processing.run') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="raw_material_id" class="form-label">Select Supplied Raw Material</label>
                <select id="raw_material_id" name="raw_material_id" class="form-control form-select" required>
                    @forelse($rawMaterials as $raw)
                        <option value="{{ $raw->id }}">
                            {{ $raw->name }} (Available: {{ $raw->quantity }} units - Supplied by {{ $raw->supplier->name }})
                        </option>
                    @empty
                        <option value="" disabled>No raw materials available. Invite suppliers to add some!</option>
                    @endforelse
                </select>
            </div>

            <div class="form-group">
                <label for="consumed_quantity" class="form-label">Quantity to Consume</label>
                <input type="number" step="0.1" id="consumed_quantity" name="consumed_quantity" class="form-control" placeholder="e.g. 50" required>
            </div>

            <div class="form-group">
                <label for="product_name" class="form-label">Output Product Name</label>
                <input type="text" id="product_name" name="product_name" class="form-control" placeholder="e.g. Cheddar Cheese or Wheat Flour" required>
            </div>

            <div class="form-group">
                <label for="output_quantity" class="form-label">Output Quantity Produced (Stock units)</label>
                <input type="number" id="output_quantity" name="output_quantity" class="form-control" placeholder="e.g. 20" required>
            </div>

            <div class="form-group">
                <label for="price" class="form-label">Unit Price ($)</label>
                <input type="number" step="0.01" id="price" name="price" class="form-control" placeholder="e.g. 45.00" required>
            </div>

            <div class="form-group" style="margin-bottom: 24px;">
                <label for="packaging_type" class="form-label">Packaging Container</label>
                <select id="packaging_type" name="packaging_type" class="form-control form-select" required>
                    <option value="Box">Cardboard Box</option>
                    <option value="Plastic Pack">Plastic Pack</option>
                    <option value="Glass Bottle">Glass Bottle</option>
                    <option value="Paper Bag">Paper Bag</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed); box-shadow: 0 4px 14px rgba(139, 92, 246, 0.3);">
                Initiate Processing Pipeline <i class="fa-solid fa-play" style="margin-left: 8px;"></i>
            </button>
        </form>
    </div>

    <!-- Active Inventory Summary -->
    <div class="panel">
        <h2 class="panel-title" style="margin-bottom: 20px;"><i class="fa-solid fa-boxes-stacked" style="margin-right: 8px; color: var(--accent-admin);"></i> Processed Products Stock</h2>
        
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Stock</th>
                        <th>Price</th>
                        <th>Packaging</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $prod)
                        <tr>
                            <td style="font-weight: 600; color: white;">{{ $prod->name }}</td>
                            <td>
                                @if($prod->stock > 0)
                                    <span class="stock-tag stock-ok"><i class="fa-solid fa-circle" style="font-size: 8px; margin-right: 6px;"></i> {{ $prod->stock }} units</span>
                                @else
                                    <span class="stock-tag stock-empty"><i class="fa-solid fa-circle-exclamation"></i> Out of Stock</span>
                                @endif
                            </td>
                            <td style="color: #22d3ee; font-weight: 600;">${{ number_format($prod->price, 2) }}</td>
                            <td>
                                <span class="badge" style="background: rgba(255, 255, 255, 0.05); color: var(--text-secondary); border: 1px solid var(--card-border);">
                                    {{ $prod->packaging_type }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--text-secondary); padding: 30px;">No processed products available yet. Run the pipeline!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
