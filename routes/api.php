<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Receives a request and use a middleware to check with token
// This route is protected by sanctum middleware, need token to access
Route::get('/v1/user', [UserController::class, 'user'])->middleware('auth:sanctum');

// Endpoint for user login
Route::post('/v1/auth/login', [AuthController::class, 'login'])
    ->middleware('throttle:login');
// Apply rate limiting to login attempts

// Endpoint for user registration
Route::post('/v1/auth/register', [AuthController::class, 'register'])
    ->middleware('throttle:register');
// Aply rate limiting to registration attempts

// Endpoint for user logout
Route::post('/v1/auth/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
