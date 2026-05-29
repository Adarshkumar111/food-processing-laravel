<?php

namespace App\Http\Controllers;

use App\Models\RawMaterial;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // ==========================================
    // FOOD PROCESSING MODULE
    // ==========================================
    public function showProcessing()
    {
        $rawMaterials = RawMaterial::where('quantity', '>', 0)->get();
        $products = Product::latest()->get();
        return view('admin.processing', compact('rawMaterials', 'products'));
    }

    public function processMaterial(Request $request)
    {
        $request->validate([
            'raw_material_id' => 'required|exists:raw_materials,id',
            'consumed_quantity' => 'required|numeric|min:0.1',
            'product_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:1',
            'output_quantity' => 'required|integer|min:1',
            'packaging_type' => 'required|string|max:255',
        ]);

        $material = RawMaterial::findOrFail($request->raw_material_id);

        if ($material->quantity < $request->consumed_quantity) {
            return redirect()->route('admin.processing')->with('error', "Insufficient Raw Material! Only {$material->quantity} units available.");
        }

        // 1. Deduct raw material quantity
        $material->quantity -= $request->consumed_quantity;
        $material->save();

        // 2. Add or Update processed product
        $product = Product::where('name', $request->product_name)->first();

        if ($product) {
            $product->stock += $request->output_quantity;
            $product->price = $request->price;
            $product->packaging_type = $request->packaging_type;
            $product->packaging_date = date('Y-m-d');
            $product->save();
        } else {
            Product::create([
                'name' => $request->product_name,
                'price' => $request->price,
                'stock' => $request->output_quantity,
                'packaging_type' => $request->packaging_type,
                'packaging_date' => date('Y-m-d'),
            ]);
        }

        return redirect()->route('admin.processing')->with('success', "Successfully processed {$request->consumed_quantity} units of {$material->name} into {$request->output_quantity} units of {$request->product_name}!");
    }

    // ==========================================
    // PRODUCT MANAGEMENT MODULE (CRUD)
    // ==========================================
    public function showProducts()
    {
        $products = Product::latest()->get();
        return view('admin.products', compact('products'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0.01',
            'stock' => 'required|integer|min:0',
            'packaging_type' => 'required|string|max:255',
            'packaging_date' => 'required|date',
        ]);

        Product::create($request->all());

        return redirect()->route('admin.products')->with('success', 'Product added successfully!');
    }

    public function updateProduct(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:products,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0.01',
            'stock' => 'required|integer|min:0',
            'packaging_type' => 'required|string|max:255',
            'packaging_date' => 'required|date',
        ]);

        $product = Product::findOrFail($request->id);
        $product->update($request->all());

        return redirect()->route('admin.products')->with('success', 'Product updated successfully!');
    }

    public function deleteProduct(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:products,id',
        ]);

        $product = Product::findOrFail($request->id);
        $product->delete();

        return redirect()->route('admin.products')->with('success', 'Product deleted successfully!');
    }

    // ==========================================
    // ORDER MANAGEMENT MODULE
    // ==========================================
    public function showOrders()
    {
        $orders = Order::with('buyer', 'items.product')->latest()->get();
        return view('admin.orders', compact('orders'));
    }

    public function updateOrderStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:orders,id',
            'status' => 'required|in:pending,completed',
        ]);

        $order = Order::findOrFail($request->id);
        $order->update([
            'status' => $request->status,
        ]);

        return redirect()->route('admin.orders')->with('success', "Order #ORD-{$order->id} status updated to {$request->status}!");
    }
}
