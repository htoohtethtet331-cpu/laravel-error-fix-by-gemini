@extends('layouts.app')

@section("title","Content")

@section('content')
    <div class="page-header">
        <h1>Create Post</h1>
    </div>

    <form action="{{ route('posts.store') }}" method="POST" class="post-form">
        @csrf
        @include('posts.form')
        <button type="submit" class="button-primary">Publish Post</button>
    </form>
@endsection
