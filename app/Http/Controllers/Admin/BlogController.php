<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::with('categories')->latest()->paginate(15);
        return view('admin.blogs.index', compact('blogs'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.blogs.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'required|image|max:2048',
            'categories' => 'array',
            'categories.*' => 'exists:categories,id',
        ]);

        $path = $request->file('image')->store('public/blogs');
        $data['image'] = basename($path);

        $blog = Blog::create($data);
        if(!empty($data['categories'])) {
            $blog->categories()->sync($data['categories']);
        }

        return redirect()->route('admin.blogs.index')->with('success','Blog created.');
    }

    public function edit(Blog $blog)
    {
        $categories = Category::all();
        return view('admin.blogs.edit', compact('blog','categories'));
    }

    public function update(Request $request, Blog $blog)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'categories' => 'array',
            'categories.*' => 'exists:categories,id',
        ]);

        if($request->hasFile('image')) {
            // delete old if exists
            if($blog->image) {
                Storage::delete('public/blogs/'.$blog->image);
            }
            $path = $request->file('image')->store('public/blogs');
            $data['image'] = basename($path);
        }

        $blog->update($data);
        $blog->categories()->sync($data['categories'] ?? []);
        return redirect()->route('admin.blogs.index')->with('success','Blog updated.');
    }

    public function destroy(Blog $blog)
    {
        $blog->delete(); // soft delete
        return back()->with('success','Blog soft-deleted.');
    }

    public function trash()
    {
        $blogs = Blog::onlyTrashed()->paginate(15);
        return view('admin.blogs.trash', compact('blogs'));
    }

    public function restore($id)
    {
        $blog = Blog::withTrashed()->findOrFail($id);
        $blog->restore();
        return back()->with('success','Blog restored.');
    }

    public function forceDelete($id)
    {
        $blog = Blog::withTrashed()->findOrFail($id);
        if($blog->image) {
            Storage::delete('public/blogs/'.$blog->image);
        }
        $blog->forceDelete();
        return back()->with('success','Blog permanently deleted.');
    }

    public function show(Blog $blog)
    {
        // optional admin view
        return view('admin.blogs.show', compact('blog'));
    }
}
