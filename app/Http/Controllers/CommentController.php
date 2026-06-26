<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Issue;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    // AJAX: Fetch paginated comments for an issue
    public function index(Issue $issue)
    {
        $comments = $issue->comments()->latest()->paginate(5);
        return response()->json($comments);
    }

    // AJAX: Validate and store a comment
    public function store(Request $request, Issue $issue)
    {   
        $validated = $request->validate([
            'author_name' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $comment = $issue->comments()->create($validated);

        return response()->json([
            'success' => true,
            'comment' => $comment
        ], 201); // 201 Created status
    }
}
