<?php

namespace App\Http\Controllers;

use App\Models\SocialLink;
use Illuminate\Http\Request;

class SocialLinkController extends Controller
{
    public function index()
    {
        $socialLinks = SocialLink::all();
        return view('admin.social_links.index', compact('socialLinks'));
    }

    public function create()
    {
        return view('admin.social_links.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'link' => 'required|url',
            'icon_file' => 'nullable|image|mimes:jpg,png,jpeg,svg,webp',
            'status' => 'required|boolean',
        ]);

        $data = $request->only(['name', 'link', 'status']);

        if ($request->hasFile('icon_file')) {
            $data['icon'] = $request->file('icon_file')->store('icons', 'public');
        }

        SocialLink::create($data);

        return redirect()->route('social-links.index')->with('success', 'Social link created successfully.');
    }



    public function show(SocialLink $socialLink)
    {
        return view('admin.social_links.show', compact('socialLink'));
    }

    public function edit(SocialLink $socialLink)
    {
        return view('admin.social_links.create', compact('socialLink'));
    }

    public function update(Request $request, SocialLink $socialLink)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'link' => 'required|url',
            'icon_file' => 'nullable|image|mimes:jpg,png,jpeg,svg,webp|max:2048',
            'status' => 'required|boolean',
        ]);

        $data = $request->only(['name', 'link', 'status']);

        if ($request->hasFile('icon_file')) {
            $data['icon'] = $request->file('icon_file')->store('icons', 'public');
        }

        $socialLink->update($data);

        return redirect()->route('social-links.index')->with('success', 'Social link updated successfully.');
    }

    public function destroy(SocialLink $socialLink)
    {
        $socialLink->delete();

        return redirect()->route('social-links.index')->with('success', 'Social link deleted successfully.');
    }




    public function toggleStatus(SocialLink $socialLink)
    {
        $socialLink->status = !$socialLink->status;
        $socialLink->save();

        return redirect()->back()->with('success', 'Status updated successfully.');
    }
}
