@extends('layout.admin')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Roles</title>
</head>
<body>
    <h1>All Roles</h1>

    @if(session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
            </tr>
        </thead>
        <tbody>
            @forelse($roles as $role)
                <tr>
                    <td>{{ $role->id }}</td>
                    <td>{{ $role->name }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2">No roles found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <br>
    <a href="{{ route('roles.create') }}">Create New Role</a>
</body>
</html>
@endsection