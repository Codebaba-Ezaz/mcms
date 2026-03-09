<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    // show list of all blogs
    public function index()
    {
        $blogs = Blog::with('category')->latest()->get();
        return view('blogs.index', compact('blogs'));
    }

    // show create blog form
    public function create()
    {
        $categories = Category::all();
        return view('blogs.create', compact('categories'));
    }

    // save a new blog to database
    public function store(Request $request)
    {
        $request->validate([
            'title'         => 'required|string|max:255',
            'content'       => 'required',
            'category_id'   => 'required|exists:categories,id',
            'feature_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // upload the feature image
        $imagePath = $request->file('feature_image')->store('blogs', 'public');

        Blog::create([
            'title'         => $request->title,
            'slug'          => Str::slug($request->title),
            'content'       => $request->content,
            'category_id'   => $request->category_id,
            'feature_image' => $imagePath,
            'status'        => 0, // unpublished by default
        ]);

        return redirect()->route('blogs.index')->with('success', 'Blog created successfully.');
    }

    // show single blog details
    public function show($id)
    {
        $blog = Blog::with('category')->findOrFail($id);
        return view('blogs.show', compact('blog'));
    }

    // show edit blog form
    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        $categories = Category::all();
        return view('blogs.edit', compact('blog', 'categories'));
    }

    // update blog in database
    public function update(Request $request, $id)
    {
        $blog = Blog::findOrFail($id);

        $request->validate([
            'title'         => 'required|string|max:255',
            'content'       => 'required',
            'category_id'   => 'required|exists:categories,id',
            'feature_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = $blog->feature_image;

        // if new image uploaded, replace old one
        if ($request->hasFile('feature_image')) {
            $imagePath = $request->file('feature_image')->store('blogs', 'public');
        }

        $blog->update([
            'title'         => $request->title,
            'slug'          => Str::slug($request->title),
            'content'       => $request->content,
            'category_id'   => $request->category_id,
            'feature_image' => $imagePath,
        ]);

        return redirect()->route('blogs.index')->with('success', 'Blog updated successfully.');
    }

    // toggle publish / unpublish status
    public function toggleStatus($id)
    {
        $blog = Blog::findOrFail($id);

        // flip the status between 0 and 1
        $blog->status = $blog->status == 1 ? 0 : 1;
        $blog->save();

        $message = $blog->status == 1 ? 'Blog published.' : 'Blog unpublished.';
        return redirect()->route('blogs.index')->with('success', $message);
    }
}
