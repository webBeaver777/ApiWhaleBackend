<?php

use App\Http\Controllers\AMLController;
use App\Http\Controllers\ImageCreateController;
use App\Http\Controllers\Web3AuthController;
use App\Http\Requests\RegistrationRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Modules\User\Models\User;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('/new/new_user', static function (RegistrationRequest $request) {

    $name = Str::random(10);

    return User::create([
        'name' => $name,
        'account' => $request->account,
        'parent' => $request->parent,
    ]);
});

Route::get('/users/auth/message', [Web3AuthController::class, 'message']);
Route::post('/users/auth/verify', [Web3AuthController::class, 'verify'])->middleware('json.response');

Route::post('image/create', [ImageCreateController::class, 'create']);
Route::delete('image/delete/{id}', [ImageCreateController::class, 'destroy']);

Route::post('aml-callback', [AMLController::class, 'callback']);
