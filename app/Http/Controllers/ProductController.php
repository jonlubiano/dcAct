<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductController extends Controller
{
    /**
     * READ: Display the product list with its relationships
     */
    public function index()
    {
        return Inertia::render('Products/Index', [
            // Spell out the exact path to make VS Code see it
            'products' => \App\Models\Product::with(['supplier', 'inventory'])->get()
        ]);
    }

    /**
     * Show the form for creating a new product
     */
    public function create()
    {
        return Inertia::render('Products/Create', [
            // Spell out the exact path to make VS Code see it
            'suppliers' => \App\Models\Supplier::all()
        ]);
    }

    /**
     * CREATE: Store a newly created product and inventory in the database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'supplier_id' => 'required|exists:suppliers,id',
            'stock_level' => 'required|integer|min:0',
        ]);

        // Spell out the exact path to make VS Code see it
        $product = \App\Models\Product::create([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'supplier_id' => $validated['supplier_id'],
        ]);

        // Spell out the exact path to make VS Code see it
        \App\Models\Inventory::create([
            'product_id' => $product->id,
            'stock_level' => $validated['stock_level'],
        ]);

        return redirect()->route('products.index');
    }

    /**
     * Show the form for editing the specified product
     */
    public function edit($id)
    {
        $product = \App\Models\Product::findOrFail($id);

        return Inertia::render('Products/Edit', [
            'product' => $product->load('inventory'),
            'suppliers' => \App\Models\Supplier::all()
        ]);
    }

    /**
     * UPDATE: Update the specified product in the database
     */
    public function update(Request $request, $id)
    {
        $product = \App\Models\Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'supplier_id' => 'required|exists:suppliers,id',
            'stock_level' => 'required|integer|min:0',
        ]);

        $product->update([
            'name' => $validated['name'],
            'price' => $validated['price'],
            'supplier_id' => $validated['supplier_id'],
        ]);

        $product->inventory->update([
            'stock_level' => $validated['stock_level'],
        ]);

        return redirect()->route('products.index');
    }

    /**
     * DELETE: Remove the specified product from the database
     */
    public function destroy($id)
    {
        $product = \App\Models\Product::findOrFail($id);
        $product->delete();
        
        return redirect()->route('products.index');
    }
}