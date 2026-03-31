@extends('layouts.admin')

@section('title', 'Meals')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Meals</h2>
    <a href="{{ route('meals.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add New Meal
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($meals->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Description</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($meals as $meal)
                            <tr>
                                <td>{{ $meal->id }}</td>
                                <td>
                                    @if($meal->image)
                                        <img src="{{ asset('storage/' . $meal->image) }}" 
                                             alt="{{ $meal->name }}" 
                                             class="img-thumbnail" 
                                             style="width: 50px; height: 50px; object-fit: cover;">
                                    @else
                                        <span class="text-muted">No image</span>
                                    @endif
                                </td>
                                <td>{{ $meal->name }}</td>
                                <td>
                                    <span class="badge bg-secondary">{{ $meal->category->name }}</span>
                                </td>
                                <td>${{ number_format($meal->price, 2) }}</td>
                                <td>
                                    <small class="text-muted">
                                        {{ Str::limit($meal->description, 50) }}
                                    </small>
                                </td>
                                <td>{{ $meal->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('meals.edit', $meal) }}" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <form action="{{ route('meals.destroy', $meal) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this meal?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                {{ $meals->links() }}
            </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No meals found. <a href="{{ route('meals.create') }}">Create your first meal</a>
            </div>
        @endif
    </div>
</div>
@endsection



