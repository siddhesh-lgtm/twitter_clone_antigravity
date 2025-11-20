<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\BookmarkController;
use Illuminate\Support\Facades\Route;

Route::get('/language/{locale}', [LanguageController::class, 'switch'])->name('language.switch');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/bookmarks', [BookmarkController::class, 'index'])->name('bookmarks.index');
    Route::post('/posts/{post}/bookmark', [BookmarkController::class, 'toggle'])->name('bookmarks.toggle');
});

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [FeedController::class, 'index'])
    ->middleware(['auth', 'verified', 'role:user']) // Example role usage
    ->name('dashboard');

use App\Http\Controllers\InteractionController;

use App\Http\Controllers\ChatController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApiController;

// API routes for SPA
Route::middleware('auth')->prefix('api')->group(function () {
    Route::get('/users/top', [ApiController::class, 'getTopUsers']);
    Route::get('/users/active', [ApiController::class, 'getActiveUsers']);
});

Route::middleware('auth')->group(function () {
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

    Route::post('/posts/{post}/like', [InteractionController::class, 'toggleLike'])->name('posts.like');
    Route::post('/posts/{post}/repost', [InteractionController::class, 'repost'])->name('posts.repost');
    Route::post('/posts/{post}/comments', [InteractionController::class, 'storeComment'])->name('posts.comments.store');
    Route::post('/users/{user}/follow', [InteractionController::class, 'toggleFollow'])->name('users.follow');
    Route::post('/users/{user}/block', [InteractionController::class, 'block'])->name('users.block');
    Route::post('/report/{type}/{id}', [InteractionController::class, 'report'])->name('report.store');

    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{user}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{user}', [ChatController::class, 'store'])->name('chat.store');
    Route::post('/chat/{user}/read', [ChatController::class, 'markAsRead'])->name('chat.read');

    Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    Route::get('/notifications/count', [App\Http\Controllers\NotificationController::class, 'getUnreadCount'])->name('notifications.count');
    Route::get('/notifications/recent', [App\Http\Controllers\NotificationController::class, 'getRecent'])->name('notifications.recent');

    Route::get('/search', [SearchController::class, 'index'])->name('search.index');
    Route::get('/u/{user:username}', [ProfileController::class, 'show'])->name('profile.show');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users.index');
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');
        Route::delete('/posts/{post}', [AdminController::class, 'deletePost'])->name('posts.delete');
        Route::get('/reports', [AdminController::class, 'reports'])->name('reports.index');
        Route::patch('/reports/{report}', [AdminController::class, 'updateReport'])->name('reports.update');
        Route::get('/logs', [AdminController::class, 'logs'])->name('logs.index');
    });
});

require __DIR__.'/auth.php';
