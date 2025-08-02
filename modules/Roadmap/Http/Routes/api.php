<?php

use Illuminate\Support\Facades\Route;
use Modules\Roadmap\Http\Controllers\RoadmapController;

Route::apiResource('/roadmap/landing', RoadmapController::class)->only(['index']);
