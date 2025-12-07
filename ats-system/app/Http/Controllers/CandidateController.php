<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Candidate;


class CandidateController extends Controller
{
    public function index(){
        $candidates=Candidate::all();
        return view('candidate.index',compact('candidates'));
    }
    public function create(){
        return view('candidate.create');
    }
    public function store(Request $request){
    $request->validate([
        'full_name' => 'required|string|max:255',
        'email' => 'required|email|unique:ats_candidates,email',
        'mobile_no' => 'required|string|max:20',
        'DOB' => 'required|date', // use lowercase 'dob' to match migration
        'address' => 'required|string',
        'city' => 'required|string|max:100',
        'higher_education' => 'required|string|max:100',
        'experience' => 'required|string',
        'skills' => 'required|string',
        'gender' => 'required|in:male,female,others',
        'technical_independent' => 'required|in:yes,no',
        'referral_source' => 'required|string|max:255',
        'resume' => 'required|mimes:pdf,doc,docx|max:2048',
        
    ]);

    // Store the uploaded resume in storage/app/public/resumes
    $resumePath = $request->file('resume')->store('resumes', 'public');

    // Save the candidate data including the stored resume path
    Candidate::create([
        'full_name' => $request->full_name,
        'email' => $request->email,
        'mobile_no' => $request->mobile_no,
        'DOB' => $request->DOB,
        'address' => $request->address,
        'city' => $request->city,
        
        'higher_education' => $request->higher_education,
        'skills' => $request->skills,
        'gender' => $request->gender,
        'technical_independent' => $request->technical_independent,
            'experience' => $request->experience, // <-- add this

        'referral_source' => $request->referral_source,
        'resume' => $resumePath, // save the stored path
    ]);

    return redirect()->back()->with('success', 'Application submitted successfully!');
}
 public function edit(Candidate $candidate){
        return view('candidate.edit',compact('candidate'));
 }
 public function show($id){
           $candidate = Candidate::findOrFail($id);
    return view('candidate.show', compact('candidate'));

 }
public function update(Request $request, Candidate $candidate)
{
    $validated = $request->validate([
        'full_name' => 'required|string|max:255',
        'email' => 'required|email|unique:ats_candidates,email,' . $candidate->id,
        'mobile_no' => 'required|string|max:20',
        'DOB' => 'required|date',
        'address' => 'required|string',
        'city' => 'required|string|max:100',
        'higher_education' => 'required|string|max:100',
        'skills' => 'required|string',
        'gender' => 'required|in:male,female,others',
        'technical_independent' => 'required|in:yes,no',
        'referral_source' => 'required|string|max:255',
        'resume' => 'nullable|mimes:pdf,doc,docx|max:2048',
        'status' => 'required|in:pending,shortlisted,rejected,selected,on_hold',
    ]);

    // Check if a new resume file has been uploaded
    if ($request->hasFile('resume')) {
        $resumePath = $request->file('resume')->store('resumes', 'public');
        $validated['resume'] = $resumePath;
    }

    // Update the candidate with the validated data
    $candidate->update($validated);
    
    return redirect()->route('candidate.index')
        ->with('success', 'Candidate updated successfully');
}
     

    
    public function destroy(Candidate $candidate){
        $candidate->delete();
        return redirect()->route('candidate.index')->with('success','candidate deleted successfully');

    }
    public function updateStatus(Candidate $candidate, $status)
{
    $allowed = ['pending', 'shortlisted', 'rejected', 'selected', 'on_hold'];

    if (!in_array($status, $allowed)) {
        return redirect()->back()->with('error', 'Invalid status');
    }

    $candidate->update(['status' => $status]);
      

    return redirect()->back()->with('success', "Candidate status updated to {$status}");
}



}
