@extends('layout.admin')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">

            <div class="card shadow-sm rounded-3">

                <!-- Header -->
                <div class="card-header d-flex justify-content-between align-items-center bg-primary-subtle text-primary">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-calendar-check me-2"></i>Schedule Interview
                    </h5>
                    <span class="badge bg-primary-subtle border border-primary text-primary rounded-pill fw-semibold px-3 py-1">
                        Candidate #{{ $candidate->id }}
                    </span>
                </div>

                <!-- Form Body -->
                <div class="card-body">

                    <form action="{{ route('interviews.store', $candidate->id) }}" method="POST">
                        @csrf

                        <!-- Candidate Info Preview -->
                        <div class="mb-4 p-3 bg-light border rounded-3 shadow-sm">
                            <p class="mb-1"><strong>Name:</strong> {{ $candidate->full_name }}</p>
                            <p class="mb-1"><strong>Email:</strong> {{ $candidate->email }}</p>
                            <p class="mb-0"><strong>Mobile:</strong> {{ $candidate->mobile_no }}</p>
                        </div>

                        <!-- Interview Round -->
                        <div class="mb-4">
                            <label for="config_id" class="form-label fw-bold mb-2">
                                <i class="bi bi-list-ol me-2 text-primary"></i>Interview Round
                            </label>
                            <select name="config_id" id="config_id" class="form-select shadow-sm rounded-3" required>
                                <option value="" disabled selected>-- Select an Interview Round --</option>
                                @foreach($rounds as $round)
                                    <option value="{{ $round->id }}">{{ $round->round_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Interview Date & Time -->
                        <div class="mb-4">
                            <label for="interview_date" class="form-label fw-bold mb-2">
                                <i class="bi bi-clock me-2 text-primary"></i>Date & Time
                            </label>
                            <input type="datetime-local"
                                   name="interview_date"
                                   id="interview_date"
                                   class="form-control shadow-sm rounded-3"
                                   required>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('candidate.index') }}" class="btn btn-outline-secondary rounded-3 px-3 py-2">
                                <i class="bi bi-x-lg me-1"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary rounded-3 px-3 py-2">
                                <i class="bi bi-send-fill me-1"></i>Schedule
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
