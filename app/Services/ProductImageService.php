<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProductImageService
{
    public function upload(Product $product, array $images): void
    {
        foreach ($images as $image) {
            if (!$image instanceof UploadedFile) {
                continue;
            }

            $path = $image->store(
                "products/{$product->id}",
                'public'
            );

            $isFirstImage = !$product->images()->exists();

            $product->images()->create([
                'image_path' => $path,
                'is_primary' => $isFirstImage,
                'sort_order' => $product->images()->count(),
            ]);
        }
    }

    public function deleteImage($image): void
    {
        Storage::disk('public')->delete($image->image_path);

        $image->delete();
    }
}