<?php

namespace App\Http\Controllers;

use App\Services\CategoryService;
use App\Services\MealService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        protected MealService $mealService,
        protected CategoryService $categoryService
    ) {}

    /**
     * Display the home page with meals grouped by categories.
     */
    public function index(Request $request): View
    {
        $selectedCategory = $request->get('category');
        
        $categories = $this->categoryService->getAll();
        $meals = $this->mealService->getFilteredByCategoryId($selectedCategory);
        
        return view('home', compact('categories', 'meals', 'selectedCategory'));
    }
}
