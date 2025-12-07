<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;

class JobController extends Controller
{
    public function index(){
        $jobs=Job::where('status','active')->orderby('created_at','desc')->get()->paginate(1);
        return view('job.index',compact('jobs'));
    }
    public function create(){
         return view('job.create');
    }
    public function store(Request $request){
        $request->validate([
            'job_title'=>'required',
        'job_description'=>'required',
        'skills_required'=>'required',
        'experience'=>'required',
        'qualification'=>'required',
        'roles_responsibilities'=>'required',
        ]);
        Job::create($request->all());
        return redirect()->route('job.index')->with('success','job created successfully');

    }
    public function edit(Job $job){
        return view('job.edit',compact('job'));

    }
    public function update(Request $request,Job $job){
$request->validate([
            'job_title'=>'required',
        'job_description'=>'required',
        'skills_required'=>'required',
        'experience'=>'required',
        'qualification'=>'required',
        'roles_responsibilities'=>'required',
        ]);
$job->update($request->all());
        return redirect()->route('job.index')->with('success','job updated successfully');


    }
    public function destroy(Job $job){
        $job->delete();
        return redirect()->route('job.index')->with('success','job deleted successfully');

    }
    public function home(){
        $jobs=Job::latest()->where('status','open')->get();
        return view('home',compact('jobs'));

    }
public function updateStatus(Request $request, $id)
{
    $job = Job::findOrFail($id);
    $job->status = $request->status;
    $job->save();

    return redirect()->back()->with('success', 'Status updated successfully.');
}


}