<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductImage extends Model
{
    // image belgons to product 
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
