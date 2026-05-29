@extends('layouts.portal')

@section('title', 'Manage Products - FoodSync')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Product Management</h1>
        <p class="page-description">Create, update, and manage details of processed food products in inventory.</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(360px, 1fr)); gap: 32px; margin-bottom: 32px;">
    <!-- Add Manual Product Form -->
    <div class="panel">
        <h2 class="panel-title" style="margin-bottom: 20px;"><i class="fa-solid fa-plus-minus" style="margin-right: 8px; color: var(--accent-admin);"></i> Register Product</h2>
        
        <form action="{{ route('admin.products.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name" class="form-label">Product Name</label>
                <input type="text" id="name" name="name" class="form-control" placeholder="e.g. Tomato Sauce" required>
            </div>

            <div class="form-group">
                <label for="price" class="form-label">Price ($)</label>
                <input type="number" step="0.01" id="price" name="price" class="form-control" placeholder="e.g. 12.50" required>
            </div>

            <div class="form-group">
                <label for="stock" class="form-label">Initial Stock</label>
                <input type="number" id="stock" name="stock" class="form-control" placeholder="e.g. 50" required>
            </div>

            <div class="form-group">
                <label for="packaging_type" class="form-label">Packaging Type</label>
                <select id="packaging_type" name="packaging_type" class="form-control form-select" required>
                    <option value="Box">Cardboard Box</option>
                    <option value="Plastic Pack">Plastic Pack</option>
                    <option value="Glass Bottle">Glass Bottle</option>
                    <option value="Paper Bag">Paper Bag</option>
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 24px;">
                <label for="packaging_date" class="form-label">Packaging Date</label>
                <input type="date" id="packaging_date" name="packaging_date" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>

            <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed); box-shadow: 0 4px 14px rgba(139, 92, 246, 0.3);">
                Create Product <i class="fa-solid fa-circle-plus" style="margin-left: 8px;"></i>
            </button>
        </form>
    </div>

    <!-- Product CRUD Table -->
    <div class="panel" style="flex-grow: 2;">
        <h2 class="panel-title" style="margin-bottom: 20px;"><i class="fa-solid fa-boxes-stacked" style="margin-right: 8px; color: var(--accent-admin);"></i> Catalog List</h2>
        
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Product Details</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $prod)
                        <tr>
                            <td>
                                <div style="font-weight: 600; color: white;">{{ $prod->name }}</div>
                                <div style="font-size: 11px; color: var(--text-secondary); margin-top: 4px;">
                                    <i class="fa-solid fa-box-open" style="margin-right: 4px;"></i> {{ $prod->packaging_type }} (Packaged: {{ $prod->packaging_date }})
                                </div>
                            </td>
                            <td>
                                <!-- Quick Update Inline -->
                                <form action="{{ route('admin.products.update') }}" method="POST" style="display: flex; gap: 4px; align-items: center;">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $prod->id }}">
                                    <input type="hidden" name="name" value="{{ $prod->name }}">
                                    <input type="hidden" name="packaging_type" value="{{ $prod->packaging_type }}">
                                    <input type="hidden" name="packaging_date" value="{{ $prod->packaging_date }}">
                                    
                                    <span style="color: var(--text-secondary); font-size: 14px;">$</span>
                                    <input type="number" step="0.01" name="price" class="form-control" style="width: 75px; padding: 6px 8px; font-size: 13px;" value="{{ $prod->price }}" required>
                            </td>
                            <td>
                                    <input type="number" name="stock" class="form-control" style="width: 60px; padding: 6px 8px; font-size: 13px; text-align: center;" value="{{ $prod->stock }}" required>
                                    <button type="submit" class="btn btn-secondary" style="width: auto; padding: 6px 8px; font-size: 11px;" title="Save Changes">
                                        <i class="fa-solid fa-floppy-disk"></i>
                                    </button>
                                </form>
                            </td>
                            <td>
                                <!-- Delete Button -->
                                <form action="{{ route('admin.products.delete') }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $prod->id }}">
                                    <button type="submit" class="btn btn-danger" style="width: auto; padding: 8px 12px; font-size: 12px; background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.2); color: var(--danger);">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--text-secondary); padding: 30px;">No products registered yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
