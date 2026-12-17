<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'brand_id',
        'name',
        'slug',
        'description',
        'status',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
        ];
    }
    // Product belong to category 
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Product belong to brand 
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    // product has many images 
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)
            ->orderBy('sort_order');
    }

    // Product has many variants 
    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }
}
