<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    // cart belgons to user 
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // cart has many items 
    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }
}
