<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Frontend Controllers
use App\Http\Controllers\Frontend\FrontendBlogController;

// Admin Controllers
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// الصفحة الرئيسية
Route::get('/', [FrontendBlogController::class, 'index'])->name('home');

// عرض تدوينة واحدة
Route::get('/blog/{blog}', [FrontendBlogController::class, 'show'])->name('blog.show');

Route::middleware('auth')->group(function () {
    Route::post('/blog/{blog}/favorite', [FrontendBlogController::class, 'toggleFavorite'])->name('blog.favorite');
    Route::get('/favorites', [FrontendBlogController::class, 'favorites'])->name('favorites.index');
});


// Dashboard + Profile Routes (من Breeze)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {

    // Blogs CRUD
    Route::resource('blogs', AdminBlogController::class)->except(['show']);

    // Trash System
    Route::get('blogs-trash', [AdminBlogController::class, 'trash'])->name('blogs.trash');
    Route::post('blogs/{id}/restore', [AdminBlogController::class, 'restore'])->name('blogs.restore');
    Route::delete('blogs/{id}/force-delete', [AdminBlogController::class, 'forceDelete'])->name('blogs.forceDelete');

    // Categories
    Route::resource('categories', AdminCategoryController::class);
});

// Auth Routes (Breeze)
require __DIR__.'/auth.php';
