<?php

namespace App\Http\Controllers;

use App\Http\Requests\Meal\StoreMealRequest;
use App\Http\Requests\Meal\UpdateMealRequest;
use App\Models\Meal;
use App\Services\CategoryService;
use App\Services\MealService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MealController extends Controller
{
    public function __construct(
        protected MealService $mealService,
        protected CategoryService $categoryService
    ) {}

    /**
     * Display a listing of the meals.
     */
    public function index(): View
    {
        $meals = $this->mealService->getAllPaginated();
        return view('admin.meals.index', compact('meals'));
    }

    /**
     * Show the form for creating a new meal.
     */
    public function create(): View
    {
        $categories = $this->categoryService->getAll();
        return view('admin.meals.create', compact('categories'));
    }

    /**
     * Store a newly created meal in storage.
     */
    public function store(StoreMealRequest $request): RedirectResponse
    {
        try {
            $this->mealService->store($request->validated(), $request->file('image'));
            return redirect()->route('meals.index')
                ->with('success', 'Meal created successfully.');
        } catch (Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Something went wrong while creating the meal.');
        }
    }

    /**
     * Display the specified meal.
     */
    public function show(Meal $meal): View
    {
        $meal->load('category');
        return view('admin.meals.show', compact('meal'));
    }

    /**
     * Show the form for editing the specified meal.
     */
    public function edit(Meal $meal): View
    {
        $categories = $this->categoryService->getAll();
        return view('admin.meals.edit', compact('meal', 'categories'));
    }

    /**
     * Update the specified meal in storage.
     */
    public function update(UpdateMealRequest $request, Meal $meal): RedirectResponse
    {
        try {
            $this->mealService->update($meal, $request->validated(), $request->file('image'));
            return redirect()->route('meals.index')
                ->with('success', 'Meal updated successfully.');
        } catch (Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Something went wrong while updating the meal.');
        }
    }

    /**
     * Remove the specified meal from storage.
     */
    public function destroy(Meal $meal): RedirectResponse
    {
        try {
            $this->mealService->delete($meal);
            return redirect()->route('meals.index')
                ->with('success', 'Meal deleted successfully.');
        } catch (Exception $e) {
            return redirect()->route('meals.index')
                ->with('error', 'Something went wrong while deleting the meal.');
        }
    }
}
