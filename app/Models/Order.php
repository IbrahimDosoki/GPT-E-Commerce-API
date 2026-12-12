<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    // Order belongs to user 
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Order has many items
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Orders has many payments 
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
