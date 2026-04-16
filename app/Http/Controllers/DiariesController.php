<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Category;

class DiariesController extends Controller
{
    public function index()
    {
        $blogs = Blog::with(['category', 'comments'])->get();

        return view('blog.index', compact('blogs'));
    }

    public function show(Blog $blog)
    {
        $blog->load('category', 'comments');

        return view('blog.show', compact('blog'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'date' => ['required', 'date'],
            'category_id' => ['required', 'exists:categories,id'],
        ]);

        Blog::create($validated);

        return redirect('/blog')->with('success', 'Blog ieraksts veiksmīgi izveidots!');
    }

    public function destroy(Blog $blog)
    {
        $blog->delete();

        return redirect('/blog')->with('success', 'Blog ieraksts izdzēsts!');
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('blog.create', compact('categories'));
    }
}