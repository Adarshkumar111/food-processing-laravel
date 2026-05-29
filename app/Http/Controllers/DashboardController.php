<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Supplier;
use App\Models\RawMaterial;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the dynamic role-based dashboard.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            // Admin stats
            $totalProducts = Product::count();
            $totalOrders = Order::count();
            $totalSuppliers = Supplier::count();
            $stockAvailable = Product::sum('stock');
            
            $recentMaterials = RawMaterial::with('supplier')->latest()->take(5)->get();
            $recentOrders = Order::with('buyer')->latest()->take(5)->get();

            return view('dashboard.admin', compact(
                'totalProducts',
                'totalOrders',
                'totalSuppliers',
                'stockAvailable',
                'recentMaterials',
                'recentOrders'
            ));
        } 
        
        if ($user->role === 'supplier') {
            // Supplier stats
            $totalSupplies = RawMaterial::where('supplier_id', $user->id)->count();
            $totalQuantity = RawMaterial::where('supplier_id', $user->id)->sum('quantity');
            $materials = RawMaterial::where('supplier_id', $user->id)->latest()->take(10)->get();

            return view('dashboard.supplier', compact(
                'totalSupplies',
                'totalQuantity',
                'materials'
            ));
        } 
        
        if ($user->role === 'buyer') {
            // Buyer stats
            $totalOrders = Order::where('buyer_id', $user->id)->count();
            $totalSpent = Order::where('buyer_id', $user->id)->where('status', 'completed')->sum('total_price');
            $orders = Order::where('buyer_id', $user->id)->latest()->take(10)->get();

            return view('dashboard.buyer', compact(
                'totalOrders',
                'totalSpent',
                'orders'
            ));
        }

        abort(403, 'Invalid Role.');
    }
}
