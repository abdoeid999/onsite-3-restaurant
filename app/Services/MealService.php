<?php

namespace App\Services;

use App\Models\Meal;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Exception;

class MealService
{
    /**
     * Get all meals with categories (to avoid N+1 problems).
     */
    public function getAllPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return Meal::with('category')->latest()->paginate($perPage);
    }

    /**
     * Get all meals, optionally filtered by category.
     */
    public function getFilteredByCategoryId(?string $categoryId): Collection
    {
        $query = Meal::with('category');

        if ($categoryId && $categoryId !== 'all') {
            $query->where('category_id', $categoryId);
        }

        return $query->get();
    }

    /**
     * Store a new meal.
     */
    public function store(array $data, $imageFile = null): Meal
    {
        try {
            return DB::transaction(function () use ($data, $imageFile) {
                if ($imageFile) {
                    $data['image'] = $imageFile->store('meals', 'public');
                }
                return Meal::create($data);
            });
        } catch (Exception $e) {
            if (isset($data['image'])) {
                Storage::disk('public')->delete($data['image']);
            }
            logger()->error('Failed to create meal: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Update a meal.
     */
    public function update(Meal $meal, array $data, $imageFile = null): Meal
    {
        try {
            return DB::transaction(function () use ($meal, $data, $imageFile) {
                if ($imageFile) {
                    if ($meal->image) {
                        Storage::disk('public')->delete($meal->image);
                    }
                    $data['image'] = $imageFile->store('meals', 'public');
                }
                $meal->update($data);
                return $meal->refresh();
            });
        } catch (Exception $e) {
            if (isset($data['image'])) {
                Storage::disk('public')->delete($data['image']);
            }
            logger()->error("Failed to update meal #{$meal->id}: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Delete a meal.
     */
    public function delete(Meal $meal): ?bool
    {
        try {
            return DB::transaction(function () use ($meal) {
                if ($meal->image) {
                    Storage::disk('public')->delete($meal->image);
                }
                return (bool) $meal->delete();
            });
        } catch (Exception $e) {
            logger()->error("Failed to delete meal #{$meal->id}: " . $e->getMessage());
            throw $e;
        }
    }
}
