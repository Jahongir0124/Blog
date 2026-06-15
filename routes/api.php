<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login']);
Route::get('category/all', [CategoryController::class, 'index']);
Route::post('category/create', [CategoryController::class, 'store']);
Route::get('category/{slug}', [CategoryController::class, 'category']);
Route::get('post/index', [PostController::class, 'index']);
Route::post('post/store', [PostController::class, 'store']);
Route::middleware('auth:sanctum')->post('user/store', [UserController::class, 'store']);


