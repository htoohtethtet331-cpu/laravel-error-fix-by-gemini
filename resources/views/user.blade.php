<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User</title>
</head>
<body>
    <h1>Users</h1>
    <ul>
        @foreach($users as $user)
        <li>
            <h1>name : {{ $user->name}}</h1>
            <h1>email : {{ $user->email}}</h1>


        </li>
        @endforeach
    </ul>
</body>
</html>