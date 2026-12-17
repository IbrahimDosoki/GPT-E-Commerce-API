<?php

namespace App\Services;

use App\Models\Brand;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BrandService
{
    /**
     * Create a new brand.
     */
    public function create(array $data): Brand
    {
        $data['slug'] = $this->generateUniqueSlug(
            $data['name']
        );

        return Brand::create($data);
    }

    /**
     * Update an existing brand.
     */
    public function update(Brand $brand, array $data): Brand
    {
        if (
            isset($data['name']) &&
            $data['name'] !== $brand->name
        ) {
            $data['slug'] = $this->generateUniqueSlug(
                $data['name'],
                $brand->id
            );
        }

        $brand->update($data);

        return $brand->refresh();
    }

    /**
     * Delete a brand.
     */
    public function delete(Brand $brand): void
    {
        if ($brand->products()->exists()) {
            throw ValidationException::withMessages([
                'brand' => [
                    'Cannot delete a brand that has products.',
                ],
            ]);
        }

        $brand->delete();
    }

    /**
     * Generate a unique slug.
     */
    private function generateUniqueSlug(
        string $name,
        ?int $ignoreId = null
    ): string {
        $baseSlug = Str::slug($name);

        $slug = $baseSlug;
        $counter = 1;

        while (
            Brand::withTrashed()
                ->where('slug', $slug)
                ->when(
                    $ignoreId,
                    fn ($query) => $query->where('id', '!=', $ignoreId)
                )
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
