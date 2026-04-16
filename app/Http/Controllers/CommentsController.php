<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Blog;
use Illuminate\Http\Request;

class CommentsController extends Controller
{
    public function store(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'author' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
        ]);

        $blog->comments()->create($validated);

        return redirect("/blog/{$blog->id}#comments")->with('success', 'Komentārs pievienots!');
    }
}
