<?php

use Illuminate\Support\Facades\Route;
use Modules\Search\Http\Controllers\SearchController;

Route::get('search/users', [SearchController::class, 'getUsers']);
