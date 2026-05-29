@extends('layouts.portal')

@section('title', 'Manage Raw Materials - FoodSync')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Raw Material Supply</h1>
        <p class="page-description">Supply raw farm goods to the food processing units.</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(360px, 1fr)); gap: 32px;">
    <!-- Add Material Form -->
    <div class="panel">
        <h2 class="panel-title" style="margin-bottom: 20px;"><i class="fa-solid fa-square-plus" style="margin-right: 8px; color: var(--accent-supplier);"></i> Add New Raw Material</h2>
        
        <form action="{{ route('supplier.materials.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name" class="form-label">Material Name</label>
                <select id="name" name="name" class="form-control form-select" required>
                    <option value="Wheat">Wheat</option>
                    <option value="Milk">Milk</option>
                    <option value="Fruits">Fruits</option>
                    <option value="Vegetables">Vegetables</option>
                    <option value="Sugar">Sugar</option>
                </select>
            </div>

            <div class="form-group">
                <label for="quantity" class="form-label">Quantity supplied (Kg / Liters)</label>
                <input type="number" step="0.1" id="quantity" name="quantity" class="form-control" placeholder="e.g. 100.5" required>
            </div>

            <div class="form-group" style="margin-bottom: 24px;">
                <label for="date" class="form-label">Supply Date</label>
                <input type="date" id="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>

            <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #10b981, #059669); box-shadow: 0 4px 14px rgba(16, 185, 129, 0.3);">
                Record Supply <i class="fa-solid fa-parachute-box" style="margin-left: 8px;"></i>
            </button>
        </form>
    </div>

    <!-- Materials Table -->
    <div class="panel" style="flex-grow: 2;">
        <h2 class="panel-title" style="margin-bottom: 20px;"><i class="fa-solid fa-list-check" style="margin-right: 8px; color: var(--accent-supplier);"></i> Supplied Batches</h2>
        
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Material</th>
                        <th>Quantity</th>
                        <th>Date</th>
                        <th>Adjust Stock</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($materials as $mat)
                        <tr>
                            <td style="font-weight: 600; color: white;">
                                @if($mat->name === 'Milk')
                                    <i class="fa-solid fa-glass-water" style="color: #67e8f9; margin-right: 6px;"></i>
                                @elseif($mat->name === 'Wheat')
                                    <i class="fa-solid fa-wheat-awn" style="color: #fcd34d; margin-right: 6px;"></i>
                                @else
                                    <i class="fa-solid fa-apple-whole" style="color: #f87171; margin-right: 6px;"></i>
                                @endif
                                {{ $mat->name }}
                            </td>
                            <td style="color: var(--accent-supplier); font-weight: 600;">{{ $mat->quantity }}</td>
                            <td style="color: var(--text-secondary);">{{ $mat->date }}</td>
                            <td>
                                <!-- Quick Update Form -->
                                <form action="{{ route('supplier.materials.update') }}" method="POST" style="display: flex; gap: 6px; align-items: center; max-width: 160px;">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $mat->id }}">
                                    <input type="number" step="0.1" name="quantity" class="form-control" style="padding: 6px 10px; font-size: 13px; text-align: center;" value="{{ $mat->quantity }}" required>
                                    <button type="submit" class="btn btn-secondary" style="width: auto; padding: 6px 10px; font-size: 12px;" title="Update Quantity">
                                        <i class="fa-solid fa-rotate"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--text-secondary); padding: 30px;">No supplies registered yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
