<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PyramidController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login',[AuthController::class,'login']);
Route::post('/register',[AuthController::class,'register']);

Route::middleware(['auth:sanctum','age.check'])->group(function () {
    Route::post('/logout',[AuthController::class,'logout']);
    Route::get('/profile',[AuthController::class,'profile']);

    Route::get('/last-7-days-posts',[PostController::class,'getPostsWithCommentsLast7Days']);
    Route::put('/posts/{post}', [PostController::class, 'update']);
});

Route::post('/calculate-height', [PyramidController::class, 'calculateHeight']);
