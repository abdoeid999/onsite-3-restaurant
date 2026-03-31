@extends('layouts.admin')

@section('title', 'View Category')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Category Details</h4>
    </div>
    <div class="card-body">
        <dl class="row">
            <dt class="col-sm-3">ID:</dt>
            <dd class="col-sm-9">{{ $category->id }}</dd>

            <dt class="col-sm-3">Name:</dt>
            <dd class="col-sm-9">{{ $category->name }}</dd>

            <dt class="col-sm-3">Slug:</dt>
            <dd class="col-sm-9"><code>{{ $category->slug }}</code></dd>

            <dt class="col-sm-3">Meals Count:</dt>
            <dd class="col-sm-9">
                <span class="badge bg-info">{{ $category->meals->count() }}</span>
            </dd>

            <dt class="col-sm-3">Created At:</dt>
            <dd class="col-sm-9">{{ $category->created_at->format('F d, Y h:i A') }}</dd>

            <dt class="col-sm-3">Updated At:</dt>
            <dd class="col-sm-9">{{ $category->updated_at->format('F d, Y h:i A') }}</dd>
        </dl>

        <div class="mt-4">
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
            <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
        </div>
    </div>
</div>
@endsection



