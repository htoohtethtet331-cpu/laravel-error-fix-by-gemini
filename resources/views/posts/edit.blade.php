@extends('layouts.app')

@section('title', 'Edit Post')

@section('content')
    <div class="page-header">
        <h1>Edit Post</h1>
    </div>

    <form action="{{ route('posts.update', $post) }}" method="POST" class="post-form">
        @csrf
        @method('PUT')
        @include('posts.form')
        <button type="submit" class="button-primary">Save Changes</button>
    </form>
@endsection
