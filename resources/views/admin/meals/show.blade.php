@extends('layouts.admin')

@section('title', 'View Meal')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Meal Details</h4>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                @if($meal->image)
                    <img src="{{ asset('storage/' . $meal->image) }}" 
                         alt="{{ $meal->name }}" 
                         class="img-fluid rounded">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 300px;">
                        <span class="text-muted">No image available</span>
                    </div>
                @endif
            </div>
            <div class="col-md-8">
                <dl class="row">
                    <dt class="col-sm-4">ID:</dt>
                    <dd class="col-sm-8">{{ $meal->id }}</dd>

                    <dt class="col-sm-4">Name:</dt>
                    <dd class="col-sm-8">{{ $meal->name }}</dd>

                    <dt class="col-sm-4">Category:</dt>
                    <dd class="col-sm-8">
                        <span class="badge bg-secondary">{{ $meal->category->name }}</span>
                    </dd>

                    <dt class="col-sm-4">Price:</dt>
                    <dd class="col-sm-8">${{ number_format($meal->price, 2) }}</dd>

                    <dt class="col-sm-4">Description:</dt>
                    <dd class="col-sm-8">{{ $meal->description ?? 'N/A' }}</dd>

                    <dt class="col-sm-4">Created At:</dt>
                    <dd class="col-sm-8">{{ $meal->created_at->format('F d, Y h:i A') }}</dd>

                    <dt class="col-sm-4">Updated At:</dt>
                    <dd class="col-sm-8">{{ $meal->updated_at->format('F d, Y h:i A') }}</dd>
                </dl>
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('meals.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
            <a href="{{ route('meals.edit', $meal) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
        </div>
    </div>
</div>
@endsection



