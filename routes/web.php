<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PostImageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReactionController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('posts', PostController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);
    Route::resource('posts.comments', CommentController::class)->shallow()->only(['store', 'update', 'destroy']);

    Route::post('/post-images', [PostImageController::class, 'store'])
        ->middleware('throttle:30,1')
        ->name('post-images.store');
    Route::post('/post-images/import', [PostImageController::class, 'import'])
        ->middleware('throttle:30,1')
        ->name('post-images.import');

    Route::post('/posts/{post}/reaction', [ReactionController::class, 'post'])->name('posts.reaction');
    Route::post('/comments/{comment}/reaction', [ReactionController::class, 'comment'])->name('comments.reaction');
});

// Registered after the auth group so `posts/create` is not captured by `posts/{post}`.
Route::resource('posts', PostController::class)->only(['index', 'show']);
Route::get('/posts_list', [PostController::class, 'list'])->name('posts.list');

require __DIR__.'/auth.php';
