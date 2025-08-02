<?php

use Illuminate\Support\Facades\Route;
use Modules\Post\Http\Controllers\PostAnswerCommentController;
use Modules\Post\Http\Controllers\PostCommentController;
use Modules\Post\Http\Controllers\PostController;

Route::apiResource('posts', PostController::class)->only(['index', 'show'])->middleware('auth.remember_token:0');
Route::get('filtration/posts', [PostController::class, 'filtration']);
Route::get('home/posts', [PostController::class, 'homePosts']);
Route::get('landing/posts', [PostController::class, 'landingPosts']);
Route::get('post-comments', [PostCommentController::class, 'index']);

Route::middleware('auth.remember_token')->group(function () {
    Route::prefix('post/answer-comments')->group(function () {
        Route::get('/{comment}', [PostAnswerCommentController::class, 'list']);
        Route::post('/{comment}/create', [PostAnswerCommentController::class, 'create']);
        Route::post('/{answer}/edit', [PostAnswerCommentController::class, 'edit']);
        Route::delete('/{answer}/delete', [PostAnswerCommentController::class, 'delete']);
    });

    Route::post('post-comments', [PostCommentController::class, 'store']);
    Route::put('post-comments', [PostCommentController::class, 'update']);
    Route::delete('post-comments/{id}', [PostCommentController::class, 'destroy']);

    Route::post('posts/{post}/like', [PostController::class, 'like']);
});
