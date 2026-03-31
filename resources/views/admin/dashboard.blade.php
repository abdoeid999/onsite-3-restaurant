@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Categories</h5>
                        <h2 class="mb-0">{{ $categoriesCount }}</h2>
                    </div>
                    <i class="bi bi-tags" style="font-size: 3rem; opacity: 0.5;"></i>
                </div>
                <a href="{{ route('categories.index') }}" class="text-white text-decoration-none mt-3 d-block">
                    View all categories <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Meals</h5>
                        <h2 class="mb-0">{{ $mealsCount }}</h2>
                    </div>
                    <i class="bi bi-cup-hot" style="font-size: 3rem; opacity: 0.5;"></i>
                </div>
                <a href="{{ route('meals.index') }}" class="text-white text-decoration-none mt-3 d-block">
                    View all meals <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2 d-md-flex">
                    <a href="{{ route('categories.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Add New Category
                    </a>
                    <a href="{{ route('meals.create') }}" class="btn btn-success">
                        <i class="bi bi-plus-circle"></i> Add New Meal
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-info" target="_blank">
                        <i class="bi bi-eye"></i> View Homepage
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection



