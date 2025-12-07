@extends('layout.admin')

@section('content')

<h1 class="mb-4 text-center">Candidate Details</h1>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Email:</strong> {{ $candidate->email }}</p>
                        <p><strong>Mobile No.:</strong> {{ $candidate->mobile_no }}</p>
                        <p><strong>Experience:</strong> {{ $candidate->experience }} years</p>
                        <p><strong>City:</strong> {{ $candidate->city }}</p>
                        <p><strong>Date of Birth:</strong> {{ \Carbon\Carbon::parse($candidate->DOB)->format('d M, Y') }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Education:</strong> {{ $candidate->higher_education }}</p>
                        <p><strong>Gender:</strong> {{ ucfirst($candidate->gender) }}</p>
                        <p><strong>Technical Independent:</strong> {{ ucfirst($candidate->technical_independent) }}</p>
                        <p><strong>Referral Source:</strong> {{ $candidate->referral_source }}</p>
                        <p><strong>Status:</strong> 
                            @switch($candidate->status)
                                @case('shortlisted')
                                    <span class="badge bg-success">Shortlisted</span>
                                    @break
                                @case('rejected')
                                    <span class="badge bg-danger">Rejected</span>
                                    @break
                                @case('selected')
                                    <span class="badge bg-primary">Selected</span>
                                    @break
                                @case('on_hold')
                                    <span class="badge bg-warning text-dark">On Hold</span>
                                    @break
                                @default
                                    <span class="badge bg-secondary">Pending</span>
                            @endswitch
                        </p>
                    </div>
                </div>
                <hr>
                <div class="mb-3">
                    <p><strong>Skills:</strong></p>
                    <p>{{ $candidate->skills }}</p>
                </div>
                <div class="mb-3">
                    <p><strong>Address:</strong></p>
                    <p>{{ $candidate->address }}</p>
                </div>
            </div>
            <div class="card-footer text-end">
                <a href="{{ route('candidate.index') }}" class="btn btn-secondary">Back to List</a>
            </div>
        </div>
    </div>
</div>

@endsection