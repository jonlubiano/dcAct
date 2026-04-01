<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            
            // The stock level as requested by the school requirements
            $table->integer('stock_level')->default(0);
            
            // Relationship: One product to one inventory
            // 'constrained()' automatically links to the 'id' on the 'products' table.
            // 'onDelete('cascade')' ensures that if a product is deleted, its inventory is too.
            $table->foreignId('product_id')->unique()->constrained()->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};