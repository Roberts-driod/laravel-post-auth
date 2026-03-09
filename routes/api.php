<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostStatusController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// Routes  for post

Route::resource('posts', PostController::class);

Route::apiResource('posts.comments', CommentController::class);
    // ->middleware('auth:sanctum');
    
Route::post('posts/{post}/comments/{comment}/flag', [CommentController::class, 'flag']);

Route::Resource('status', PostStatusController::class)
    ->middleware('auth:sanctum');

// AUTH

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::post('/test', [AuthController::class, 'test']);