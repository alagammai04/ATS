@extends('layout.admin')

@section('content')

<div class="container mt-5">

    {{-- <h1>Welcome {{Auth::user()->name}}</h1> --}}
</div>
    <div class="list-group">
        <div class="list-group">
    <a href="/admin/job" class="list-group-item list-group-item-action">Posted Jobs</a>
    <a href="/candidate/list" class="list-group-item list-group-item-action">Candidate List</a>
<form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
    @csrf
</form>

<a href="{{ route('admin.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
    Logout
</a>


        </div>
        @endsection
    
