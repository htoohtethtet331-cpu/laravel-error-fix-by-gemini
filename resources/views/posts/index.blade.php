@extends('layouts.app')

@section('title', 'Posts')

@section('content')
    <div class="page-header">
        <h1>Posts</h1>
        <a href="{{ route('posts.create') }}" class="button-primary">Create New Post</a>
    </div>

    <form class="search-form" action="{{ route('posts.index') }}" method="GET">
        <input type="text" name="searchPosts" value="{{ old('searchPosts', $search) }}" placeholder="Search posts...">
        <button type="submit">Search</button>
    </form>

    @if($posts->isEmpty())
        <p class="empty-state">No posts found.</p>
    @else
        <div class="post-list">
            @foreach ($posts as $post)
                <article class="post-card">
                    <h2><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h2>
                    <p>{{ \Illuminate\Support\Str::limit($post->description, 180) }}</p>
                    <div class="post-card-actions">
                        <a href="{{ route('posts.show', $post) }}" class="button-secondary">View</a>
                        <a href="{{ route('posts.edit', $post) }}" class="button-secondary">Edit</a>
                        <form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="button-danger">Delete</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="pagination">
            {{ $posts->withQueryString()->links() }}
        </div>
    @endif
@endsection
