<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BlogPostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TweetController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    if (Auth::check()) {
        return redirect('/posts');
    }
    return view('welcome');
})->name('welcome');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Blog posts
    Route::resource('posts', BlogPostController::class);
    Route::post('/posts/{post}/archive', [BlogPostController::class, 'archive'])->name('posts.archive');
    
    // Tweets
    Route::post('/posts/{post}/tweets/generate', [TweetController::class, 'generate'])->name('tweets.generate');
    Route::post('/tweets/{tweet}/mark-posted', [TweetController::class, 'markAsPosted'])->name('tweets.mark-posted');
    Route::post('/tweets/{tweet}/mark-discarded', [TweetController::class, 'markAsDiscarded'])->name('tweets.mark-discarded');
    Route::post('/tweets/{tweet}/restore', [TweetController::class, 'restore'])->name('tweets.restore');
    Route::put('/tweets/{tweet}', [TweetController::class, 'update'])->name('tweets.update');
    Route::delete('/tweets/{tweet}', [TweetController::class, 'destroy'])->name('tweets.destroy');
    Route::post('/posts/{post}/tweets/regenerate', [TweetController::class, 'regenerate'])->name('tweets.regenerate');
});
