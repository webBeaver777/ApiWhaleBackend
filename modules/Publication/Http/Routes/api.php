<?php

use Illuminate\Support\Facades\Route;
use Modules\Publication\Http\Controllers\AnswerCommentController;
use Modules\Publication\Http\Controllers\CommentController;
use Modules\Publication\Http\Controllers\PublicationController;
use Modules\Publication\Http\Controllers\PublicationDiscoverController;

Route::apiResource('publications', PublicationController::class)
    ->only(['show']);

Route::middleware('auth.remember_token')->group(function () {
    Route::apiResource('publications', PublicationController::class)->only(['store', 'destroy']);
    Route::post('publications/{id}', [PublicationController::class, 'update']);
    Route::get('publications-user-followers', [PublicationController::class, 'getWithUserFollowers']);
    Route::get('publications-liked/{id}', [PublicationController::class, 'getLikedPublications']);
    Route::get('publications-user/{id}', [PublicationController::class, 'getUserPublications']);
    Route::post('publications/{id}/like', [PublicationController::class, 'like'])->middleware('auth.remember_token');

    // comments
    Route::prefix('comments/{publication}')->group(function () {
        Route::get('/', [CommentController::class, 'list']);
        Route::post('create', [CommentController::class, 'create']);
    });

    Route::prefix('comments')->group(function () {
        Route::post('edit/{comment}', [CommentController::class, 'edit']);
        Route::delete('delete/{comment}', [CommentController::class, 'delete']);
    });

    // answer comments
    Route::prefix('answer-comments')->group(function () {
        Route::get('/list/{comment_id}', [AnswerCommentController::class, 'list']);
        Route::post('create', [AnswerCommentController::class, 'create']);
        Route::post('{answer_id}/edit', [AnswerCommentController::class, 'edit']);
        Route::delete('{answer_id}/delete/', [AnswerCommentController::class, 'delete']);
    });
});

Route::get('publications-discover', [PublicationDiscoverController::class, 'getDiscoverPublications'])->middleware('auth.remember_token:0');
Route::get('publications-discover-users', [PublicationDiscoverController::class, 'getDiscoverUsers'])->middleware('auth.remember_token:0');
