<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    // Allows the store method to mass-assign these columns
    protected $fillable = ['name', 'price', 'supplier_id'];

    // This links the product back to its Supplier
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    // This links the product to its specific Inventory row
    public function inventory(): HasOne
    {
        return $this->hasOne(Inventory::class);
    }
}