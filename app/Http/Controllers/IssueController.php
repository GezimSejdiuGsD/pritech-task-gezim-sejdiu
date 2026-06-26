<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Issue;
use App\Models\Project;
use App\Models\Tag;

class IssueController extends Controller
{
    public function index(Request $request)
    {
        $query = Issue::with(['project', 'tags']);

        // Implement text search condition parameters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Standard filter drop downs
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('priority')) $query->where('priority', $request->priority);

        $issues = $query->latest()->get();

        if ($request->ajax()) {
            return response()->json(['issues' => $issues]);
        }

        $tags = Tag::all();
        return view('issues.index', compact('issues', 'tags'));
    }

    public function create()
    {
        $projects = Project::all();
        $tags = Tag::all();
        
        return view('issues.create', compact('projects', 'tags'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:open,in_progress,closed',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date',
            'tags' => 'nullable|array',    
            'tags.*' => 'exists:tags,id',
        ]);

        $issue = Issue::create($validated);

        if ($request->has('tags')) {
            $issue->tags()->sync($request->tags);
        }

        return redirect()->route('issues.index')->with('success', 'Issue created successfully.');
    }

    public function show(Issue $issue)
    {
        $issue->load(['project', 'tags']);
        $allTags = Tag::all(); 

        return view('issues.show', compact('issue', 'allTags'));
    }

    public function edit(Issue $issue)
    {
        $projects = Project::all();
        $tags = Tag::all(); 

        return view('issues.edit', compact('issue', 'projects', 'tags'));
    }

    public function update(Request $request, Issue $issue)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:open,in_progress,closed',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date',
        ]);

        $issue->update($validated);

        return redirect()->route('issues.index')->with('success', 'Issue updated successfully.');
    }

    public function destroy(Issue $issue)
    {
        $issue->delete();
        return redirect()->route('issues.index')->with('success', 'Issue deleted successfully.');
    }

    public function toggleUser(Request $request, Issue $issue)
    {
        $request->validate(['user_id' => 'required|exists:users,id']);

        $result = $issue->users()->toggle($request->user_id);
        
        return response()->json([
            'success' => true,
            'assigned' => count($result['attached']) > 0,
            'current_users' => $issue->users()->get(['users.id', 'users.name'])
        ]);
    }
}
