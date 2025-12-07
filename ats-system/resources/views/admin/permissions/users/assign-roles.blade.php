@extends('layout.admin')

@section('content')
<h1>Assign Roles to {{ $user->name }}</h1>

<form action="{{ route('users.roles.update', $user->id) }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Select Roles</label><br>
        @foreach($roles as $role)
            <div class="form-check form-check-inline">
                <input type="checkbox"
                       name="roles[]"
                       value="{{ $role->id }}"
                       class="form-check-input"
                       {{ in_array($role->id, $userRoles) ? 'checked' : '' }}>
                <label class="form-check-label">{{ $role->name }}</label>
            </div>
        @endforeach
    </div>

    <button type="submit" class="btn btn-primary">Save</button>
</form>
@endsection
