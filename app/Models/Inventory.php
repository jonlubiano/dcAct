<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inventory extends Model
{
    protected $fillable = ['stock_level', 'product_id'];

    // One inventory belongs to one product (whiteboard rule)
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}