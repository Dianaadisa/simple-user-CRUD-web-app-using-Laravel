<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Models\Post;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        $posts = Post::where('user_id', auth()->id())->get();
    } else {
        $posts = [];
    }

    return view('home', ['posts' => $posts]);
});

Route::post('/register', [UserController::class, 'register']);
Route::post('/logout', [UserController::class, 'logout']);
Route::post('/login', [UserController::class, 'login']);
Route::post('/create-post', [PostController::class, 'store'])->middleware('auth');
Route::get('/edit-post/{post}',[postController::class, 'showEditscreen']);
Route::put('/edit-post/{post}',[postController::class, 'actuallyupdatepost']);
Route::delete('/delete-post/{post}',[postController::class, 'delete post']);
