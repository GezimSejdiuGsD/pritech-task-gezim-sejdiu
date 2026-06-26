<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tag;
use App\Models\Issue;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::all();
        return view('tags.index', compact('tags'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:tags,name|max:50',
            'color' => 'nullable|string|max:7', // Supports Hex colors like #FFFFFF
        ]);

        Tag::create($validated);

        return redirect()->route('tags.index')->with('success', 'Tag created successfully.');
    }

    // AJAX Endpoint for toggling tags
    public function toggleTag(Request $request, Issue $issue)
    {
        $request->validate([
            'tag_id' => 'required|exists:tags,id'
        ]);

        // .toggle() automatically attaches if absent, or detaches if present
        $result = $issue->tags()->toggle($request->tag_id);
        
        return response()->json([
            'success' => true,
            'attached' => count($result['attached']) > 0,
            'current_tags' => $issue->tags()->get()
        ]);
    }
}
