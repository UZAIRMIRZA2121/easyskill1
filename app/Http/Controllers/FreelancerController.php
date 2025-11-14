<?php

namespace App\Http\Controllers;

use App\Models\Freelancer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FreelancerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $freelancer = Freelancer::where('user_id', Auth::id())->first();
        return view('admin.students.freelancers.index', compact('freelancer'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('freelancers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'contact_no' => 'required|string',
            'highest_qualification' => 'required|string',
            'resume_link' => 'required|url',
            'project_link' => 'nullable|url',
            'skills' => 'required|string',
            'favorite_course' => 'required|string',
            'reason_for_favorite_course' => 'required|string',
        ]);

        Freelancer::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'email' => $request->email,
            'contact_no' => $request->contact_no,
            'highest_qualification' => $request->highest_qualification,
            'resume_link' => $request->resume_link,
            'project_link' => $request->project_link,
            'skills' => $request->skills,
            'favorite_course' => $request->favorite_course,
            'reason_for_favorite_course' => $request->reason_for_favorite_course,
        ]);

        return redirect()->back()->with('success', 'Application submitted successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Freelancer $freelancer)
    {
        return view('freelancers.show', compact('freelancer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Freelancer $freelancer)
    {
        return view('freelancers.edit', compact('freelancer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $freelancer = Freelancer::findOrFail($id); // Find freelancer by ID
    
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'contact_no' => 'required|string|max:20',
            'highest_qualification' => 'required|string|max:255',
            'resume_link' => 'required|url',
            'project_link' => 'nullable|url',
            'skills' => 'required|string',
            'favorite_course' => 'required|string|max:255',
            'reason_for_favorite_course' => 'required|string',
        ]);
    
        // If the freelancer was rejected, change the status to 'pending'
        if ($freelancer->status == 'rejected') {
            $request->merge(['status' => 'pending']);
        }
    
        // Update freelancer details, ensuring status is 'pending' if previously rejected
        $freelancer->update($request->all());
    
        return redirect()->back()->with('success', 'Freelancer updated successfully');
    }
    
    
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $freelancer = Freelancer::findOrFail($id);
        $freelancer->delete();
    
        return redirect()->route('freelance.index')->with('success', 'Freelancer deleted successfully');
    }

    public function freelancing_approved_index(){

        $freelancers = Freelancer::where('status' , 'accepted')->get();
        return view('admin.freelancers.approved-index', compact('freelancers'));
    }
    public function freelancing_requested_index(){

        $freelancers = Freelancer::where('status' , 'pending')->get();
        return view('admin.freelancers.requested-index', compact('freelancers'));
    }
    public function requested_accepted($id)
{
    $freelancer = Freelancer::findOrFail($id);
    $freelancer->status = 'accepted';
    $freelancer->save();

    return redirect()->back()->with('success', 'Freelancer approved successfully.');
}

public function requested_rejected(Request $request, $id)
{
    $freelancer = Freelancer::findOrFail($id);
    $freelancer->status = 'rejected';
    $freelancer->note = $request->rejection_note; // Store rejection reason
    $freelancer->save();
   
    return redirect()->back()->with('success', 'Freelancer rejected successfully.');
}

    
}
