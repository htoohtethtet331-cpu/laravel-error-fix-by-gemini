<!DOCTYPE html>
<html>

<head>
    <title>Search Users</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Search Users</h2>

<form action="/users" method="Get">
    <input type="text" name="searchUser" value="{{ $search }}" >
    <button type="submit">Search</button>

</form>

<hr>
@foreach($users as $user)
    <p>{{ $user->name }} - {{ $user->email }}</p>
@endforeach

{{ $users->links() }} <!-- 👈 pagination UI -->
</body>
</html>