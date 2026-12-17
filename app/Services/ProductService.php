<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductService
{
    public function __construct(
        protected ProductImageService $imageService
    ) {}

    public function create(array $data): Product
    {
        return DB::transaction(function () use ($data) {

            $variants = $data['variants'];
            $images = $data['images'] ?? [];

            unset($data['variants'], $data['images']);

            $data['slug'] = $this->generateUniqueSlug($data['name']);

            $product = Product::create($data);

            foreach ($variants as $variantData) {
                $attributeValueIds = $variantData['attribute_value_ids'] ?? [];

                unset($variantData['attribute_value_ids']);

                $variant = $product->variants()->create($variantData);

                $variant->attributeValues()->sync($attributeValueIds);
            }

            if ($images) {
                $this->imageService->upload($product, $images);
            }

            return $product->load([
                'category',
                'brand',
                'variants.attributeValues.attribute',
                'images',
            ]);
        });
    }

    public function update(Product $product, array $data): Product
    {
        return DB::transaction(function () use ($product, $data) {

            $variants = $data['variants'] ?? null;
            $images = $data['images'] ?? [];

            unset($data['variants'], $data['images']);

            if (isset($data['name']) && $data['name'] !== $product->name) {
                $data['slug'] = $this->generateUniqueSlug(
                    $data['name'],
                    $product->id
                );
            }

            $product->update($data);

            if ($variants !== null) {
                foreach ($variants as $variantData) {
                    $attributeValueIds =
                        $variantData['attribute_value_ids'] ?? [];

                    unset($variantData['attribute_value_ids']);

                    // لو فيه ID يبقى تحديث Variant موجود
                    if (!empty($variantData['id'])) {
                        $variant = $product->variants()
                            ->findOrFail($variantData['id']);

                        $variant->update($variantData);
                    } else {
                        $variant = $product->variants()
                            ->create($variantData);
                    }

                    $variant->attributeValues()->sync($attributeValueIds);
                }
            }

            if ($images) {
                $this->imageService->upload($product, $images);
            }

            return $product->load([
                'category',
                'brand',
                'variants.attributeValues.attribute',
                'images',
            ]);
        });
    }

    private function generateUniqueSlug(
        string $name,
        ?int $ignoreId = null
    ): string {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Product::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) =>
                    $query->where('id', '!=', $ignoreId)
                )
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }
}