<?php

use Illuminate\Support\Facades\Route;
use Modules\ForceCoin\Http\Controllers\AboutController;
use Modules\ForceCoin\Http\Controllers\FAQController;
use Modules\ForceCoin\Http\Controllers\RoadmapController;
use Modules\ForceCoin\Http\Controllers\SmartContractController;

Route::prefix('forcecoin')->group(function () {
    Route::get('smart-contracts', [SmartContractController::class, 'index']);
    Route::get('faq', [FAQController::class, 'index']);
    Route::get('roadmap', [RoadmapController::class, 'index']);
    Route::get('about', [AboutController::class, 'index']);
});
