@extends('layout.header')

@section('content')
<div class="container mt-5">

    <!-- Hero Section -->
    <div class="text-center mb-5">
        <h1 class="fw-bold">Find Your Dream Job</h1>
        <p class="text-muted">Search and apply for the latest jobs posted here.</p>
        <a href="#" class="btn btn-primary btn-lg">Explore More..</a>
    </div>

    <!-- Job Listings -->
    <h2 class="mb-4">Latest Jobs</h2>
    <div class="row">
        @foreach($jobs as $job)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title">{{ $job->job_title }}</h5>
                    <p class="card-text text-muted">{{ Str::limit($job->job_description, 100) }}</p>
                    <p><strong>Skills:</strong> {{ $job->skills_required }}</p>
                    <a href="candidate/create" class="btn btn-outline-primary btn-sm">Apply Now</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>
@endsection
