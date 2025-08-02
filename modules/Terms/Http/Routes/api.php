<?php

use Illuminate\Support\Facades\Route;
use Modules\Terms\Http\Controllers\TermsController;

Route::apiResource('/terms', TermsController::class)->only(['index']);
