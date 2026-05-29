<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BuyerController extends Controller
{
    public function showShop()
    {
        $products = Product::latest()->get();
        return view('buyer.shop', compact('products'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock < $request->quantity) {
            return redirect()->route('buyer.products')->with('error', "Insufficient Stock! We only have {$product->stock} units left in stock.");
        }

        // Database transaction to guarantee consistency
        DB::transaction(function () use ($product, $request) {
            // 1. Deduct Product Stock
            $product->stock -= $request->quantity;
            $product->save();

            // 2. Create Order
            $order = Order::create([
                'buyer_id' => Auth::id(),
                'total_price' => $product->price * $request->quantity,
                'status' => 'pending',
            ]);

            // 3. Create Order Item
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'price' => $product->price,
            ]);
        });

        return redirect()->route('buyer.orders')->with('success', 'Order placed successfully! Your request is pending Admin review.');
    }

    public function showOrderHistory()
    {
        $orders = Order::with('items.product')->where('buyer_id', Auth::id())->latest()->get();
        return view('buyer.orders', compact('orders'));
    }
}
