<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'status' => $this->status,
            'is_featured' => $this->is_featured,

            'category' => $this->whenLoaded('category'),
            'brand' => $this->whenLoaded('brand'),

            'variants' => ProductVariantResource::collection(
                $this->whenLoaded('variants')
            ),

            'images' => $this->whenLoaded('images', function () {
                return $this->images->map(fn ($image) => [
                    'id' => $image->id,
                    'url' => asset('storage/' . $image->image_path),
                    'is_primary' => $image->is_primary,
                    'sort_order' => $image->sort_order,
                ]);
            }),

            'created_at' => $this->created_at,
        ];
    }
}