<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    // Cart item belongs to cart 
    public function cart(): BelongsTo
    {
        return $this->belongsTo(Cart::class);
    }

    // cart item belongs to product variant 
    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }
}
