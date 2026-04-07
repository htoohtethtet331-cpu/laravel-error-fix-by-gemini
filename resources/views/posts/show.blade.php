@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <div class="page-header">
        <h1>{{ $post->title }}</h1>
        <div class="post-meta">Published on {{ $post->created_at->format('F j, Y') }}</div>
    </div>

    <div class="post-body">
        <p>{{ $post->description }}</p>
    </div>

    <div class="post-actions">
        <a href="{{ route('posts.edit', $post) }}" class="button-secondary">Edit</a>
        <form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline-form">
            @csrf
            @method('DELETE')
            <button type="submit" class="button-danger">Delete</button>
        </form>
        <a href="{{ route('posts.index') }}" class="button-link">Back to posts</a>
    </div>
@endsection
