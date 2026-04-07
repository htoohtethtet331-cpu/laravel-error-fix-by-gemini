<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users - Blog</title>
    <link rel="stylesheet" href="/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }

        .container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #333;
            margin-bottom: 20px;
        }

        .search-form {
            margin-bottom: 20px;
        }

        .search-form input[type="text"] {
            padding: 8px;
            width: 200px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .search-form button {
            padding: 8px 16px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .search-form button:hover {
            background: #0056b3;
        }

        .user-item {
            padding: 15px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .user-item:last-child {
            border-bottom: none;
        }

        .user-info h3 {
            margin: 0;
            color: #333;
        }

        .user-info p {
            margin: 5px 0 0 0;
            color: #666;
        }


        .results-info {
            color: #666;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .no-results {
            text-align: center;
            padding: 40px;
            color: #666;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Users</h1>

        <!-- Search Form -->
        <form class="search-form" method="GET" action="/users">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search by name or email...">
            <button type="submit">Search</button>
        </form>

        <!-- Results Info -->
        @if($users->total() > 0)
        <div class="results-info">
            Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} users
            @if($search)
            for "{{ $search }}"
            @endif
        </div>
        @endif

        <!-- Users List -->
        @forelse($users as $user)
        <div class="user-item">
            <div class="user-info">
                <h3>{{ $user->name }}</h3>
                <p>{{ $user->email }}</p>
            </div>
            <small style="color: #999;">
                ID: {{ $user->id }}
            </small>
        </div>
        @empty
        <div class="no-results">
            @if($search)
            <h3>No users found</h3>
            <p>Try a different search term.</p>
            @else
            <h3>No users yet</h3>
            <p>Users will appear here once added to the system.</p>
            @endif
        </div>
        @endforelse

        <!-- Pagination -->
        @if($users->hasPages())
        <div class="pagination">
            {{ $users->appends(["search" => $search ])-> links()}}
        </div>
        @endif
    </div>
</body>

</html>