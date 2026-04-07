<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Blog')</title>
    <link rel="stylesheet" href="{{ asset('css/posts.css') }}">
</head>
<body>
    <header class="site-header">
        <nav class="site-nav">
            <a href="{{ route('posts.index') }}">Blog</a>
            <a href="{{ route('posts.create') }}">New Post</a>
            <a href="{{ url('/users') }}">Users</a>
        </nav>
    </header>

    <main class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
