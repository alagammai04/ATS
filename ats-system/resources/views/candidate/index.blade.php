@extends('layout.admin')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">All Candidates</h1>
    <div class="d-flex align-items-center">
        <span class="badge text-bg-secondary me-3">
            Total Candidates: {{ $candidates->count() }}
        </span>
        <a href="#" class="btn btn-outline-success me-2" title="Export to CSV">
            <i class="bi bi-file-earmark-arrow-down me-1"></i> Export
        </a>
        <div class="input-group" style="max-width: 300px;">
            <input type="text" class="form-control" placeholder="Search candidates..." aria-label="Search candidates">
            <button class="btn btn-outline-secondary" type="button">
                <i class="bi bi-search"></i>
            </button>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile No.</th>
                        <th>Experience</th>
                        <th>City</th>
                        <th>Education</th>
                        <th>Skills</th>
                        <th class="text-center">Resume</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($candidates as $candidate)
                        <tr>
                            <td>{{ $candidate->full_name }}</td>
                            <td>{{ $candidate->email }}</td>
                            <td>{{ $candidate->mobile_no }}</td>
                            <td>{{ $candidate->experience }}</td>
                            <td>{{ $candidate->city }}</td>
                            <td>{{ $candidate->higher_education }}</td>
                            <td title="{{ $candidate->skills }}">{{ Str::limit($candidate->skills, 40) }}</td>
                            <td class="text-center">
                                <a href="{{ Storage::url($candidate->resume) }}" target="_blank" class="btn btn-sm btn-outline-primary" title="View Resume">
                                    <i class="bi bi-file-earmark-person"></i>
                                </a>
                            </td>
                            <td>
                                @switch($candidate->status)
                                    @case('shortlisted')
                                        <span class="badge rounded-pill text-bg-success">Shortlisted</span>
                                        @break
                                    @case('rejected')
                                        <span class="badge rounded-pill text-bg-danger">Rejected</span>
                                        @break
                                    @case('selected')
                                        <span class="badge rounded-pill text-bg-primary">Selected</span>
                                        @break
                                    @case('on_hold')
                                        <span class="badge rounded-pill text-bg-warning">On Hold</span>
                                        @break
                                    @default
                                        <span class="badge rounded-pill text-bg-secondary">Pending</span>
                                @endswitch
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center">
                                    <div class="btn-group me-1">
                                        <button class="btn btn-sm btn-outline-dark dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            Status
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <form action="{{ route('candidates.updateStatus', ['candidate' => $candidate->id, 'status' => 'shortlisted']) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="dropdown-item text-success">Shortlist</button>
                                                </form>
                                            </li>
                                            <li>
                                                <form action="{{ route('candidates.updateStatus', ['candidate' => $candidate->id, 'status' => 'on_hold']) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="dropdown-item text-warning">On Hold</button>
                                                </form>
                                            </li>
                                            <li>
                                                <form action="{{ route('candidates.updateStatus', ['candidate' => $candidate->id, 'status' => 'rejected']) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="dropdown-item text-danger">Reject</button>
                                                </form>
                                            </li>
                                            <li>
                                                <form action="{{ route('candidates.updateStatus', ['candidate' => $candidate->id, 'status' => 'selected']) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="dropdown-item text-primary">Select</button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                    <a href="{{ route('interviews.create', $candidate->id) }}" class="btn btn-sm btn-primary me-1" title="Schedule Interview">
                                        <i class="bi bi-calendar-plus"></i>
                                    </a>
                                    <a href="{{ route('candidate.show', $candidate->id) }}" class="btn btn-sm btn-outline-secondary me-1" title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('candidate.edit', $candidate->id) }}" class="btn btn-sm btn-outline-secondary me-1" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('candidate.destroy', $candidate->id) }}" method="POST" class="d-inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this candidate?');">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">No candidates found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection