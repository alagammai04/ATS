@extends('layout.admin')

@section('content')
<div class="container-fluid py-4 bg-gray-100">
    <div class="row">
        <div class="col-lg-6 col-md-8 mx-auto">
            <div class="card shadow-lg border-0 rounded-xl mt-5">
                <div class="card-header rounded-t-xl text-center pt-4 pb-3" style="background: linear-gradient(135deg, #e0f2fe, #bfdbfe);">
                    <svg class="mb-2" xmlns="http://www.w3.org/2000/svg" width="60" height="60" fill="#2563eb" viewBox="0 0 16 16">
                        <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                        <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
                    </svg>
                    <h3 class="font-weight-bold text-dark mb-0">Create New User</h3>
                </div>
                <div class="card-body px-5 pb-5 pt-4">
                    <form method="POST" action="{{ route('users.store') }}">
                        @csrf
                        <div class="form-floating mb-4">
                            <input type="text" name="name" id="name" class="form-control" placeholder=" " required>
                            <label for="name">Full Name</label>
                        </div>
                        <div class="form-floating mb-4">
                            <input type="email" name="email" id="email" class="form-control" placeholder=" " required>
                            <label for="email">Email address</label>
                        </div>
                        <div class="form-floating mb-4">
                            <input type="password" name="password" id="password" class="form-control" placeholder=" " required>
                            <label for="password">Password</label>
                        </div>
                        <div class="form-group mb-4">
                            <label for="role" class="form-label text-muted">User Role</label>
                            <select name="role_id" id="role" class="form-select">
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="d-grid mt-4">
                            
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill shadow-sm">
                                Create User
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Custom styles to achieve the requested look and feel */
    body {
        background-color: #f7f7f7;
    }
    .card {
        border-radius: 1rem;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }
    .card-header {
        border-radius: 1rem 1rem 0 0;
        color: #fff;
    }
    .form-control, .form-select {
        border-radius: 0.5rem;
        padding: 1rem 0.75rem;
        border: 1px solid #e2e8f0;
    }
    .form-floating label {
        color: #9ca3af;
        transition: all 0.2s ease;
    }
    .form-control:focus, .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.25);
    }
    .btn-primary {
        background-color: #2563eb;
        border-color: #2563eb;
        border-radius: 9999px;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }
    .btn-primary:hover {
        background-color: #1d4ed8;
        border-color: #1d4ed8;
        transform: translateY(-1px);
    }
</style>
