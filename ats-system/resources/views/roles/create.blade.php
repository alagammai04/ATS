@extends('layout.admin')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Role</title>
</head>
<body>
    <h1>Create New Role</h1>
    <form action="{{ route('roles.store') }}" method="POST">
        @csrf
        <div>
            <label for="name">Role Name:</label>
            <input type="text" id="name" name="name" required>
        </div>
        <button type="submit">Create Role</button>
    </form>
</body>
</html>
@endsection