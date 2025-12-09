@extends('layouts.app')

@section('title', $category->name . ' - Laravel CRUD')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">{{ $category->name }}</h2>
                    <div class="btn-group" role="group">
                        <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this post?')">
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6 text-md-end">
                        <strong>Created:</strong> {{ $category->created_at->format('F d, Y \a\t g:i A') }}
                    </div>
                </div>
                
                <div class="mb-4">
                    <h5>Description:</h5>
                    <p class="lead">{{ $category->description }}</p>
                </div>
                
                <div class="text-center">
                    <a href="{{ route('categories.index') }}" class="btn btn-secondary">Back to Posts</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
