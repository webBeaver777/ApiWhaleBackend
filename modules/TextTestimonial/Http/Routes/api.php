<?php

use Illuminate\Support\Facades\Route;
use Modules\TextTestimonial\Http\Controllers\TestimonialController;

Route::middleware('auth.remember_token')->group(function () {
    Route::apiResource('testimonials', TestimonialController::class)
        ->only(['store']);
});

Route::apiResource('testimonials', TestimonialController::class)
    ->only(['index']);
