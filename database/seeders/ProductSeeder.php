<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\Inventory;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create a Supplier
        $supplier = Supplier::create([
            'name' => 'GlowSkin Beauty Supplies',
            'contact_email' => 'wholesale@glowskin.com'
        ]);

        // 2. Create Products tied to that Supplier
        $product1 = Product::create([
            'name' => 'Hydrating Moisturizer',
            'price' => 25.50,
            'supplier_id' => $supplier->id
        ]);

        $product2 = Product::create([
            'name' => 'Cetaphil Gentle Facial Cleanser',
            'price' => 15.00,
            'supplier_id' => $supplier->id
        ]);

        // 3. Create Inventories tied to those Products
        // This fulfills the "One product to one inventory" rule from the whiteboard
        Inventory::create([
            'product_id' => $product1->id, 
            'stock_level' => 10
        ]);
        
        Inventory::create([
            'product_id' => $product2->id, 
            'stock_level' => 5
        ]);
    }
}