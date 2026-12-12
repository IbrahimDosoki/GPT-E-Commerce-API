<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WishlistItem extends Model
{
    // wishlist item belongs to wishlist 
    public function wishlist(): BelongsTo
    {
        return $this->belongsTo(Wishlist::class);
    }

    // wishlist items belongs to product 
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
