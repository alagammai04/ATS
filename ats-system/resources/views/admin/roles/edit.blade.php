@extends('layout.admin')

@section('content')
<h1>Edit Role</h1>
<form action="{{ route('roles.update', $role->id) }}" method="POST">
    @csrf @method('PUT')

    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" value="{{ $role->name }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control">{{ $role->description }}</textarea>
    </div>

    <div class="mb-3">
        <label>Assign Permissions</label><br>
        @foreach($permissions as $permission)
            <div class="form-check form-check-inline">
                <input type="checkbox" 
                       name="permissions[]" 
                       value="{{ $permission->id }}" 
                       class="form-check-input"
                       {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                <label class="form-check-label">{{ $permission->name }}</label>
            </div>
        @endforeach
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
</form>
@endsection
