<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $blogs = $user->favorites()->with('categories')->paginate(12);
        return view('frontend.favorites', compact('blogs'));
    }

    public function toggle(Blog $blog)
    {
        $user = Auth::user();
        if($user->favorites()->where('blog_id', $blog->id)->exists()){
            $user->favorites()->detach($blog->id);
            return back()->with('success','Removed from favorites');
        } else {
            $user->favorites()->attach($blog->id);
            return back()->with('success','Added to favorites');
        }
    }
}
