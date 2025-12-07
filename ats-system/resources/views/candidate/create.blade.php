@extends('layout.header')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-success text-white text-center rounded-top-4">
                    <h4 class="mb-0">Candidate Registration</h4>
                </div>
                <div class="card-body p-4">

                    <form action="{{ route('candidate.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Full Name -->
                        <div class="mb-3">
                            <label for="full_name" class="form-label">Full Name</label>
                            <input type="text" id="full_name" name="full_name" class="form-control" placeholder="Enter your full name" value="{{ old('full_name') }}" required>
                            @error('full_name') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" value="{{ old('email') }}" required>
                            @error('email') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <!-- Mobile Number -->
                        <div class="mb-3">
                            <label for="mobile_no" class="form-label">Mobile Number</label>
                            <input type="text" id="mobile_no" name="mobile_no" class="form-control" placeholder="Enter your mobile number" value="{{ old('mobile_no') }}" required>
                            @error('mobile_no') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <!-- Date of Birth -->
                        <div class="mb-3">
                            <label for="DOB" class="form-label">Date of Birth</label>
                            <input type="date" id="DOB" name="DOB" class="form-control" value="{{ old('dob') }}">
                            @error('DOB') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <!-- Experience -->
                        <div class="mb-3">
                            <label for="experience" class="form-label">Experience</label>
                            <input type="number" id="experience" name="experience" class="form-control" value="{{ old('experience') }}">
                            @error('experience') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <!-- Address -->
                        <div class="mb-3">
                            <label for="address" class="form-label">Address</label>
                            <textarea id="address" name="address" class="form-control" rows="2" placeholder="Enter your address">{{ old('address') }}</textarea>
                            @error('address') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <!-- City -->
                        <div class="mb-3">
                            <label for="city" class="form-label">City</label>
                            <input type="text" id="city" name="city" class="form-control" placeholder="Enter your city" value="{{ old('city') }}">
                            @error('city') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <!-- Higher Education -->
                        <div class="mb-3">
                            <label for="higher_education" class="form-label">Higher Education</label>
                            <input type="text" id="higher_education" name="higher_education" class="form-control" placeholder="e.g. B.E / B.Tech / MCA" value="{{ old('higher_education') }}">
                            @error('higher_education') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <!-- Skills -->
                        <div class="mb-3">
                            <label for="skills" class="form-label">Skills</label>
                            <textarea id="skills" name="skills" class="form-control" rows="2" placeholder="List your skills">{{ old('skills') }}</textarea>
                            @error('skills') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <!-- Gender -->
                        <div class="mb-3">
                            <label for="gender" class="form-label">Gender</label>
                            <select id="gender" name="gender" class="form-select">
                                <option value="male" {{ old('gender')=='male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender')=='female' ? 'selected' : '' }}>Female</option>
                                <option value="others" {{ old('gender')=='others' ? 'selected' : '' }}>Others</option>
                            </select>
                            @error('gender') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <!-- Technical Independent -->
                        <div class="mb-3">
                            <label for="technical_independent" class="form-label">Are you technically independent?</label>
                            <select id="technical_independent" name="technical_independent" class="form-select">
                                <option value="yes" {{ old('technical_independent')=='yes' ? 'selected' : '' }}>Yes</option>
                                <option value="no" {{ old('technical_independent')=='no' ? 'selected' : '' }}>No</option>
                            </select>
                            @error('technical_independent') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <!-- Referral Source -->
                        <div class="mb-3">
                            <label for="referral_source" class="form-label">How did you hear about us?</label>
                            <input type="text" id="referral_source" name="referral_source" class="form-control" placeholder="e.g. LinkedIn, Friend, Website" value="{{ old('referral_source') }}">
                            @error('referral_source') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <!-- Resume Upload -->
                        <div class="mb-3">
                            <label for="resume" class="form-label">Upload Resume</label>
                            <input type="file" id="resume" name="resume" class="form-control">
                            @error('resume') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <!-- Submit -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg">Submit Application</button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
