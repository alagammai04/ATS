<?php

namespace App\Http\Controllers;

use App\Mail\InterviewScheduledMail;
use App\Models\Candidate;
use App\Models\ScheduleInterview;
use App\Models\Interview; // config table for rounds
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class InterviewController extends Controller
{
    public function create($candidate_id)
    {
        $candidate = Candidate::findOrFail($candidate_id);
        $rounds = Interview::all(); // fetch all config rounds
        return view('interviews.create', compact('candidate', 'rounds'));
    }

    public function store(Request $request, $candidate_id)
    {
        $request->validate([
            'config_id'      => 'required|exists:ats_cfg_interviews,id',
            'interview_date' => 'required|date',
        ]);

        // ✅ fetch candidate
        $candidate = Candidate::findOrFail($candidate_id);

        // ✅ fetch round (from config table)
        $round = Interview::findOrFail($request->config_id);

        // ✅ save scheduled interview
        $interview = ScheduleInterview::create([
            'candidate_id'   => $candidate_id,
            'config_id'      => $request->config_id,
            'interview_date' => $request->interview_date,
            'status'         => 'Scheduled',
        ]);

        // ✅ send email notification
        Mail::to($candidate->email)->send(
            new InterviewScheduledMail(
                $candidate,
                $round->round_name,
                $request->interview_date
            )
        );

        return redirect()->route('candidate.index')
                         ->with('success', 'Interview scheduled successfully and email sent!');
    }
}
