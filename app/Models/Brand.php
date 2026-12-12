<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brand extends Model
{
    // Brand has many products 
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
