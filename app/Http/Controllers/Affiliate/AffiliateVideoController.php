<?php

namespace App\Http\Controllers\Affiliate;

use App\Http\Controllers\Controller;
use App\Models\AffiliateVideo;
use App\Models\Module;
use Illuminate\Http\Request;

class AffiliateVideoController extends Controller
{
    public function index(Request $request)
    {
        $query = AffiliateVideo::with('module');

        if ($request->has('module_id')) {
            $query->where('module_id', $request->module_id);
        }

        $videos = $query->latest()->paginate(10);
        $modules = Module::all();
        return view('admin.affiliate.links.index', compact('videos', 'modules'));
    }


    public function create()
    {
        $modules = Module::all();
        return view('admin.affiliate.links.create', compact('modules'));
    }

    public function store(Request $request)
    {
        try {
            // Validate the request
            $request->validate([
                'module_id' => 'required|exists:modules,id',
                'title' => 'required|string|max:255',
                'url' => 'required|url',
                'duration' => 'nullable|string',
                'order' => 'nullable|integer',
            ]);
           
            // Create the AffiliateVideo record
            AffiliateVideo::create($request->only(['module_id', 'title', 'url', 'duration', 'order']));

            // Redirect with success message
            return redirect()->route('affiliate.links.index')->with('success', 'Video added successfully.');

        } catch (\Exception $e) {
            // Show the error for debugging
            dd($e->getMessage());
        }
    }


    public function edit(AffiliateVideo $affiliateVideo)
    {
        $modules = Module::all();
        return view('admin.affiliate.links.edit', compact('affiliateVideo', 'modules'));
    }

    public function update(Request $request, AffiliateVideo $affiliateVideo)
    {
        $request->validate([
            'module_id' => 'required|exists:modules,id',
            'title' => 'required|string|max:255',
            'url' => 'required|url',
            'duration' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);

        $affiliateVideo->update($request->all());

        return redirect()->route('affiliate.links.index')->with('success', 'Video updated successfully.');
    }

    public function destroy(AffiliateVideo $affiliateVideo)
    {
        $affiliateVideo->delete();
        return redirect()->route('affiliate-videos.index')->with('success', 'Video deleted successfully.');
    }
}
