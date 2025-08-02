<?php

use Illuminate\Support\Facades\Route;
use Modules\Contest\Http\Controllers\ContestController;

Route::get('contest', [ContestController::class, 'index'])->name('contest.index');
