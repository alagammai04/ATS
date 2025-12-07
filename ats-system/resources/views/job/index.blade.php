@extends('layout.admin')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Posted Jobs</h1>

    <!-- Add Job Button -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addJobModal">
            <i class="bi bi-plus-circle me-2"></i> Add Job
        </button>
    </div>

    <!-- Jobs Table -->
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>s.no</th>
                        <th>Job Title</th>
                        <th>Skills</th>
                        <th>Experience</th>
                        <th>Qualification</th>
                        <th>Status</th>
                        <th>Posted On</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jobs as $job)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $job->job_title }}</td>
                            <td>{{ $job->skills_required }}</td>
                            <td>{{ $job->experience }}</td>
                            <td>{{ $job->qualification }}</td>
                            <td>
                                <form action="{{ url('/admin/job/'.$job->id.'/status') }}" method="POST">
                                    @csrf
                                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                        <option value="open" {{ $job->status == 'open' ? 'selected' : '' }}>Open</option>
                                        <option value="closed" {{ $job->status == 'closed' ? 'selected' : '' }}>Closed</option>
                                    </select>
                                </form>
                            </td>

                            <td>{{ $job->created_at->format('d M Y') }}</td>

                            <td class="text-center">
                                <a href="{{ route('job.edit', $job->id) }}" class="btn btn-sm btn-outline-secondary ms-1 mt-1" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                               

                                <form action="{{ route('job.destroy', $job->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger ms-1 mt-1" title="Delete" onclick="return confirm('Are you sure you want to delete this job?');">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">No jobs posted yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Job Modal -->
<div class="modal fade" id="addJobModal" tabindex="-1" aria-labelledby="addJobModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addJobModalLabel">Add New Job</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addJobForm" action="{{ route('job.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="jobTitle" class="form-label">Job Title</label>
                        <input type="text" class="form-control" id="jobTitle" name="job_title" required>
                    </div>
                    <div class="mb-3">
                        <label for="job_description" class="form-label">Job Description</label>
                        <textarea name="job_description" id="job_description" class="form-control" rows="5"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="skills_required" class="form-label">Skills Required</label>
                        <textarea name="skills_required" id="skills_required" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="experience" class="form-label">Experience</label>
                        <input type="text" class="form-control" id="experience" name="experience" required>
                    </div>
                    <div class="mb-3">
                        <label for="qualification" class="form-label">Qualification</label>
                        <input type="text" class="form-control" id="qualification" name="qualification" required>
                    </div>
                    <div class="mb-3">
                        <label for="roles_responsibilities" class="form-label">Roles & Responsibilities</label>
                        <textarea name="roles_responsibilities" id="roles_responsibilities" class="form-control" rows="5"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" form="addJobForm" class="btn btn-primary">Save Job</button>
            </div>
        </div>
    </div>
</div>
@endsection