<?php

namespace App\Http\Controllers\Affiliate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Module;
use App\Models\AffiliateVideo;
use App\Models\AffiliateMcq;

class AdminAffiliateModuleController extends Controller
{
    // List all modules
    public function index()
    {
        $modules = Module::with(['videos', 'mcqs'])->orderBy('order')->get();
        return view('admin.affiliate.modules.index', compact('modules'));
    }
    public function create(Module $module)
    {

        return view('admin.affiliate.modules.create');
    }

    // Show single module with videos & MCQs
    public function show(Module $module)
    {
        $module->load(['videos', 'mcqs']);
        return view('affiliate.modules.show', compact('module'));
    }

    // Create a new module
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);

        Module::create($request->only('title', 'description', 'order'));
        return redirect()->route('affiliate.modules.index')->with('success', 'Module created successfully.');
    }
    // Show the edit form for a module
    public function edit(Module $module)
    {
        return view('admin.affiliate.modules.edit', compact('module'));
    }
    // Update a module
    public function update(Request $request, Module $module)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);

        $module->update($request->only('title', 'description', 'order'));
        return redirect()->route('affiliate.modules.index', $module->id)->with('success', 'Module updated successfully.');
    }

    // Delete a module
    public function destroy(Module $module)
    {
        $module->delete();
        return redirect()->route('affiliate.modules.index')->with('success', 'Module deleted successfully.');
    }

    // ---------------- Videos ----------------

    
    // Add video to a module
    public function storeVideo(Request $request, Module $module)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|string',
            'duration' => 'nullable|integer',
            'order' => 'nullable|integer',
        ]);

        $module->videos()->create($request->only('title', 'url', 'duration', 'order'));
        return redirect()->route('admin.affiliate.modules.show', $module->id)->with('success', 'Video added successfully.');
    }

    // Update video
    public function updateVideo(Request $request, Module $module, $videoId)
    {
        $video = $module->videos()->findOrFail($videoId);

        $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|string',
            'duration' => 'nullable|integer',
            'order' => 'nullable|integer',
        ]);

        $video->update($request->only('title', 'url', 'duration', 'order'));
        return redirect()->route('admin.affiliate.modules.show', $module->id)->with('success', 'Video updated successfully.');
    }

    // Delete video
    public function destroyVideo(Module $module, $videoId)
    {
        $video = $module->videos()->findOrFail($videoId);
        $video->delete();
        return redirect()->route('admin.affiliate.modules.show', $module->id)->with('success', 'Video deleted successfully.');
    }

    // ---------------- MCQs ----------------

    // Add MCQ to module
    public function storeMcq(Request $request, Module $module)
    {
        $request->validate([
            'question' => 'required|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'required|string',
            'option_d' => 'required|string',
            'correct_option' => 'required|in:A,B,C,D',
        ]);

        $module->mcqs()->create($request->only('question', 'option_a', 'option_b', 'option_c', 'option_d', 'correct_option'));
        return redirect()->route('admin.affiliate.modules.show', $module->id)->with('success', 'MCQ added successfully.');
    }

    // Update MCQ
    public function updateMcq(Request $request, Module $module, $mcqId)
    {
        $mcq = $module->mcqs()->findOrFail($mcqId);

        $request->validate([
            'question' => 'required|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'required|string',
            'option_d' => 'required|string',
            'correct_option' => 'required|in:A,B,C,D',
        ]);

        $mcq->update($request->only('question', 'option_a', 'option_b', 'option_c', 'option_d', 'correct_option'));
        return redirect()->route('admin.affiliate.modules.show', $module->id)->with('success', 'MCQ updated successfully.');
    }

    // Delete MCQ
    public function destroyMcq(Module $module, $mcqId)
    {
        $mcq = $module->mcqs()->findOrFail($mcqId);
        $mcq->delete();
        return redirect()->route('admin.affiliate.modules.show', $module->id)->with('success', 'MCQ deleted successfully.');
    }
}
