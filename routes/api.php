<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;
use App\Http\Controllers\API\NewsController;
use App\Http\Controllers\API\CommentController;
use App\Http\Controllers\API\AuthController;
use App\Http\Middleware\CheckAdmin;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {

    
    Route::get('/me', function () {
        return response()->json(auth()->user());
    });

    
    Route::get('/news', [NewsController::class, 'index']);
    Route::get('/news/{id}', [NewsController::class, 'show']);

    
    Route::middleware(CheckAdmin::class)->group(function () {
    Route::get('/news/{id}', [NewsController::class, 'show'])->where('id', '[0-9]+');
    Route::post('/news', [NewsController::class, 'store']);  
    Route::put('/news/{id}', [NewsController::class, 'update'])->where('id', '[0-9]+');
    Route::delete('/news/{id}', [NewsController::class, 'destroy'])->where('id', '[0-9]+');

    });

    Route::get('/news/{id}/comments', [CommentController::class, 'index']);
    Route::post('/news/{id}/comments', [CommentController::class, 'store']);
    });
