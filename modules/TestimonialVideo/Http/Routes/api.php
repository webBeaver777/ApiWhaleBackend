<?php

use Illuminate\Support\Facades\Route;
use Modules\TestimonialVideo\Http\Controllers\VideoTestimonialController;

Route::get('video-testimonials', [VideoTestimonialController::class, 'index']);
