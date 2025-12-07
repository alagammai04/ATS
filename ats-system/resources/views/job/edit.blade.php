@extends('layout.admin')

@section('content')

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-primary text-white text-center py-4 rounded-top-3">
                    <h1 class="h3 mb-0">
                        <i class="bi bi-pencil-square me-2"></i>Edit Job Posting
                    </h1>
                </div>
                <div class="card-body p-5">
                    <form action="{{ route('job.update', $job->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">
                            <div class="col-md-12">
                                <label for="jobTitle" class="form-label d-flex align-items-center">
                                    <i class="bi bi-person-badge me-2 text-primary"></i> Job Title
                                </label>
                                <input type="text" class="form-control form-control-lg" id="jobTitle" name="job_title" value="{{ old('job_title', $job->job_title) }}" required>
                            </div>
                            
                            <div class="col-md-12">
                                <label for="jobDescription" class="form-label d-flex align-items-center">
                                    <i class="bi bi-file-earmark-text me-2 text-primary"></i> Job Description
                                </label>
                                <textarea class="form-control" id="jobDescription" name="job_description" rows="6" required>{{ old('job_description', $job->job_description) }}</textarea>
                            </div>

                            <div class="col-md-6">
                                <label for="skillsRequired" class="form-label d-flex align-items-center">
                                    <i class="bi bi-tools me-2 text-primary"></i> Skills Required
                                </label>
                                <input type="text" class="form-control" id="skillsRequired" name="skills_required" value="{{ old('skills_required', $job->skills_required) }}">
                            </div>

                            <div class="col-md-6">
                                <label for="experience" class="form-label d-flex align-items-center">
                                    <i class="bi bi-briefcase me-2 text-primary"></i> Experience
                                </label>
                                <input type="text" class="form-control" id="experience" name="experience" value="{{ old('experience', $job->experience) }}">
                            </div>

                            <div class="col-md-6">
                                <label for="qualification" class="form-label d-flex align-items-center">
                                    <i class="bi bi-mortarboard me-2 text-primary"></i> Qualification
                                </label>
                                <input type="text" class="form-control" id="qualification" name="qualification" value="{{ old('qualification', $job->qualification) }}">
                            </div>

                            <div class="col-md-6">
                                <label for="status" class="form-label d-flex align-items-center">
                                    <i class="bi bi-toggle-on me-2 text-primary"></i> Status
                                </label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="open" {{ old('status', $job->status) == 'open' ? 'selected' : '' }}>Open</option>
                                    <option value="closed" {{ old('status', $job->status) == 'closed' ? 'selected' : '' }}>Closed</option>
                                </select>
                            </div>
                            
                            <div class="col-md-12">
                                <label for="rolesResponsibilities" class="form-label d-flex align-items-center">
                                    <i class="bi bi-clipboard-check me-2 text-primary"></i> Roles & Responsibilities
                                </label>
                                <textarea class="form-control" id="rolesResponsibilities" name="roles_responsibilities" rows="6">{{ old('roles_responsibilities', $job->roles_responsibilities) }}</textarea>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end gap-3">
                            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-x-circle me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-arrow-repeat me-2"></i>Update Job
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection