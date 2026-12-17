<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CategoryService
{
    public function create(array $data): Category
    {
        return DB::transaction(function () use ($data) {

            $data['slug'] = $this->generateUniqueSlug($data['name']);

            $this->validateParent($data['parent_id'] ?? null);

            return Category::create($data);
        });
    }

    public function update(Category $category, array $data): Category
    {
        return DB::transaction(function () use ($category, $data) {

            if (isset($data['name']) && $data['name'] !== $category->name) {
                $data['slug'] = $this->generateUniqueSlug(
                    $data['name'],
                    $category->id
                );
            }

            if (array_key_exists('parent_id', $data)) {
                $this->validateParent(
                    $data['parent_id'],
                    $category
                );
            }

            $category->update($data);

            return $category->refresh();
        });
    }

    private function validateParent(
        ?int $parentId,
        ?Category $category = null
    ): void {

        if (!$parentId) {
            return;
        }

        if ($category && $category->id === $parentId) {
            throw ValidationException::withMessages([
                'parent_id' => 'A category cannot be its own parent.',
            ]);
        }

        if (!$category) {
            return;
        }

        // نجيب كل أبناء التصنيف الحالي
        $descendantIds = $this->getDescendantIds($category);

        if (in_array($parentId, $descendantIds, true)) {
            throw ValidationException::withMessages([
                'parent_id' => 'You cannot move a category under one of its descendants.',
            ]);
        }
    }

    private function getDescendantIds(Category $category): array
    {
        $ids = [];

        foreach ($category->children as $child) {
            $ids[] = $child->id;

            $ids = array_merge(
                $ids,
                $this->getDescendantIds($child)
            );
        }

        return $ids;
    }

    private function generateUniqueSlug(
        string $name,
        ?int $ignoreId = null
    ): string {

        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Category::withTrashed()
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

    public function delete(Category $category): void
    {
        if ($category->products()->exists()) {
            throw ValidationException::withMessages([
                'category' => 'Cannot delete a category that has products.',
            ]);
        }

        if ($category->children()->exists()) {
            throw ValidationException::withMessages([
                'category' => 'Cannot delete a category that has child categories.',
            ]);
        }

        $category->delete();
    }
}