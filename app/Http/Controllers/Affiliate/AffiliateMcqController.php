<?php

namespace App\Http\Controllers\Affiliate;

use App\Http\Controllers\Controller;
use App\Models\AffiliateMcq;
use App\Models\Module;
use Illuminate\Http\Request;

class AffiliateMcqController extends Controller
{
    // Show all MCQs
    public function index()
    {
        $modules = Module::all(); // assuming you have a Module model
        $mcqs = AffiliateMcq::with('module')->get();

        return view('admin.affiliate.mcqs.index', compact('modules', 'mcqs'));
    }


    // Show create form
    public function create()
    {
        $modules = Module::all();
        return view('admin.affiliate.mcqs.create', compact('modules'));
    }

    // Store new MCQ
    public function store(Request $request)
    {
        $request->validate([
            'module_id' => 'required|exists:modules,id',
            'question' => 'required|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'nullable|string',
            'option_d' => 'nullable|string',
            'correct_option' => 'required|in:A,B,C,D',
        ]);

        AffiliateMcq::create($request->all());

        return redirect()->route('affiliate.mcqs.index')->with('success', 'MCQ added successfully.');
    }

    // Show single MCQ
    public function show(AffiliateMcq $mcq)
    {
        return view('admin.affiliate.mcqs.show', compact('mcq'));
    }

    // Show edit form
    public function edit(AffiliateMcq $mcq)
    {
        $modules = Module::all();
        return view('admin.affiliate.mcqs.edit', compact('mcq', 'modules'));
    }

    // Update MCQ
    public function update(Request $request, AffiliateMcq $mcq)
    {
        $request->validate([
            'module_id' => 'required|exists:modules,id',
            'question' => 'required|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'nullable|string',
            'option_d' => 'nullable|string',
            'correct_option' => 'required|in:A,B,C,D',
        ]);

        $mcq->update($request->all());

        return redirect()->route('affiliate.mcqs.index')->with('success', 'MCQ updated successfully.');
    }

    // Delete MCQ
    public function destroy(AffiliateMcq $mcq)
    {
        $mcq->delete();
        return redirect()->route('affiliate.mcqs.index')->with('success', 'MCQ deleted successfully.');
    }
}
