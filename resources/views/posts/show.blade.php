@extends('layouts.app')

@section('title', $post->title . ' - Laravel CRUD')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">{{ $post->title }}</h2>
                    <div class="btn-group" role="group">
                        <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="d-inline">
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
                    <div class="col-md-6">
                        <strong>Author:</strong> {{ $post->user->name ?? 'Unknown' }}
                    </div>
                    <div class="col-md-6 text-md-end">
                        <strong>Created:</strong> {{ $post->created_at->format('F d, Y \a\t g:i A') }}
                    </div>
                </div>
                
                <div class="mb-4">
                    <h5>Content:</h5>
                    <p class="lead">{{ $post->content }}</p>
                </div>
                
                <div class="mb-4">
                    <h5>Categories:</h5>
                    @if($post->categories->count() > 0)
                        @foreach($post->categories as $category)
                            <span class="badge bg-primary me-2">{{ $category->name }}</span>
                        @endforeach
                    @else
                        <span class="text-muted">No categories assigned</span>
                    @endif
                </div>
                
                @if($post->comments->count() > 0)
                <div class="mb-4">
                    <h5>Comments ({{ $post->comments->count() }}):</h5>
                    <div class="list-group">
                        @foreach($post->comments as $comment)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between">
                                <strong>{{ $comment->user->name ?? 'Anonymous' }}</strong>
                                <small class="text-muted">{{ $comment->created_at->format('M d, Y') }}</small>
                            </div>
                            <p class="mb-0 mt-1">{{ $comment->content }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
                
                <div class="text-center">
                    <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back to Posts</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
