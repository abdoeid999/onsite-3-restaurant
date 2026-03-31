<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Exception;

class CategoryService
{
    /**
     * Get all categories with pagination.
     */
    public function getAllPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return Category::latest()->paginate($perPage);
    }

    /**
     * Get all categories.
     */
    public function getAll(): Collection
    {
        return Category::all();
    }

    /**
     * Store a new category.
     */
    public function store(array $data): Category
    {
        try {
            return DB::transaction(fn () => Category::create($data));
        } catch (Exception $e) {
            logger()->error('Failed to create category: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Update an existing category.
     */
    public function update(Category $category, array $data): Category
    {
        try {
            return DB::transaction(function () use ($category, $data) {
                $category->update($data);
                return $category;
            });
        } catch (Exception $e) {
            logger()->error("Failed to update category #{$category->id}: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Delete a category.
     */
    public function delete(Category $category): bool
    {
        try {
            return DB::transaction(function () use ($category) {
                if ($category->meals()->count() > 0) {
                    throw new Exception('Cannot delete category with existing meals.');
                }
                return (bool) $category->delete();
            });
        } catch (Exception $e) {
            logger()->error("Failed to delete category #{$category->id}: " . $e->getMessage());
            throw $e;
        }
    }
}
