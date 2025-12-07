@extends('layout.admin')

@section('content')

<h1 class="mb-4 text-center">Edit Candidate Details</h1>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                {{-- IMPORTANT: We need to add 'enctype="multipart/form-data"' to handle the resume file input --}}
                <form action="{{ route('candidate.update', $candidate->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="full_name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" value="{{ old('full_name', $candidate->full_name) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $candidate->email) }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="mobile_no" class="form-label">Mobile Number</label>
                        <input type="text" class="form-control" id="mobile_no" name="mobile_no" value="{{ old('mobile_no', $candidate->mobile_no) }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="DOB" class="form-label">DOB</label>
                            <input type="date" class="form-control" id="DOB" name="DOB" value="{{ old('DOB', $candidate->DOB) }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control" id="address" name="address" rows="5" required>{{ old('address', $candidate->address) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="city" class="form-label">City</label>
                        <input type="text" class="form-control" id="city" name="city" value="{{ old('city', $candidate->city) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="higher_education" class="form-label">Higher Education</label>
                        <input type="text" class="form-control" id="higher_education" name="higher_education" value="{{ old('higher_education', $candidate->higher_education) }}" required>
                    </div>

                    {{-- Add these missing fields to your form --}}
                    <div class="mb-3">
                        <label for="skills" class="form-label">Skills</label>
                        <textarea class="form-control" id="skills" name="skills" required>{{ old('skills', $candidate->skills) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="gender" class="form-label">Gender</label>
                        <select name="gender" id="gender" class="form-control" required>
                            <option value="male" {{ $candidate->gender == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ $candidate->gender == 'female' ? 'selected' : '' }}>Female</option>
                            <option value="others" {{ $candidate->gender == 'others' ? 'selected' : '' }}>Others</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="technical_independent" class="form-label">Technical Independent</label>
                        <select name="technical_independent" id="technical_independent" class="form-control" required>
                            <option value="yes" {{ $candidate->technical_independent == 'yes' ? 'selected' : '' }}>Yes</option>
                            <option value="no" {{ $candidate->technical_independent == 'no' ? 'selected' : '' }}>No</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="referral_source" class="form-label">Referral Source</label>
                        <input type="text" class="form-control" id="referral_source" name="referral_source" value="{{ old('referral_source', $candidate->referral_source) }}" required>
                    </div>

                    {{-- This is the resume field. It is not required for updates due to the 'nullable' rule in the controller. --}}
                    <div class="mb-3">
                        <label for="resume" class="form-label">Resume (Optional for update)</label>
                        <input type="file" class="form-control" id="resume" name="resume">
                    </div>
                    
                    <div class="mb-3">
                        <label for="status">Application Status</label>
                        <select name="status" id="status" class="form-control" required>
                            <option value="pending" {{ $candidate->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="shortlisted" {{ $candidate->status == 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                            <option value="rejected" {{ $candidate->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            <option value="selected" {{ $candidate->status == 'selected' ? 'selected' : '' }}>Selected</option>
                            <option value="on_hold" {{ $candidate->status == 'on_hold' ? 'selected' : '' }}>On Hold</option>
                        </select>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('candidate.index') }}" class="btn btn-outline-secondary me-md-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-arrow-repeat me-2"></i>Update Candidate
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection