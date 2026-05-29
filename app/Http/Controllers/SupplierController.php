<?php

namespace App\Http\Controllers;

use App\Models\RawMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupplierController extends Controller
{
    public function index()
    {
        $materials = RawMaterial::where('supplier_id', Auth::id())->latest()->get();
        return view('supplier.materials', compact('materials'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|numeric|min:0.1',
            'date' => 'required|date',
        ]);

        RawMaterial::create([
            'supplier_id' => Auth::id(),
            'name' => $request->name,
            'quantity' => $request->quantity,
            'date' => $request->date,
        ]);

        return redirect()->route('supplier.materials')->with('success', 'Raw material added successfully!');
    }

    public function updateQuantity(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:raw_materials,id',
            'quantity' => 'required|numeric|min:0',
        ]);

        $material = RawMaterial::where('id', $request->id)
            ->where('supplier_id', Auth::id())
            ->firstOrFail();

        $material->update([
            'quantity' => $request->quantity,
        ]);

        return redirect()->route('supplier.materials')->with('success', 'Quantity updated successfully!');
    }
}
