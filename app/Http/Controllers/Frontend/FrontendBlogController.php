<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Category;

class FrontendBlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::with('categories')->latest();

        if($request->filled('category')) {
            $query->whereHas('categories', function($q) use ($request) {
                $q->where('id', $request->category);
            });
        }

        $blogs = $query->paginate(10);
        $categories = Category::all();
        return view('frontend.index', compact('blogs','categories'));
    }

    public function show(Blog $blog)
    {
        $blog->load('categories');
        return view('frontend.show', compact('blog'));
    }

    public function favorites()
    {
        $blogs = auth()->user()->favorites()->paginate(10);
        return view('frontend.favorites', compact('blogs'));
    }

    public function toggleFavorite(Blog $blog)
    {
        $user = auth()->user();

        if ($user->favorites()->where('blog_id', $blog->id)->exists()) {
            // اذا المدونة مضافة مسبقاً → إزالة
            $user->favorites()->detach($blog->id);
        } else {
            // اضافة للمفضلة
            $user->favorites()->attach($blog->id);
        }

        return back()->with('success', 'تم تحديث المفضلة');
    }
}
