<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\FrontendBlogController as FrontBlog;

use App\Http\Controllers\Admin\BlogController as AdminBlog;
use App\Http\Controllers\Admin\CategoryController as AdminCategory;

Route::get('/', [FrontBlog::class, 'index'])->name('home');
Route::get('/blog/{blog}', [FrontBlog::class, 'show'])->name('blogs.show');

Route::middleware('auth')->group(function(){
    Route::post('/blog/{blog}/favorite', [FrontBlog::class, 'toggleFavorite'])->name('blog.favorite');
   Route::get('/favorites', [FrontBlog::class, 'favorites'])->name('favorites.index');

});

// Admin routes
Route::prefix('admin')->name('admin.')->group(function(){
    Route::middleware(['auth','admin'])->group(function(){
        Route::resource('blogs', AdminBlog::class)->except(['show']);
        Route::get('blogs-trash', [AdminBlog::class, 'trash'])->name('blogs.trash');
        Route::post('blogs/{id}/restore', [AdminBlog::class, 'restore'])->name('blogs.restore');
        Route::delete('blogs/{id}/force-delete', [AdminBlog::class, 'forceDelete'])->name('blogs.forceDelete');

        Route::resource('categories', AdminCategory::class);
    });
});
