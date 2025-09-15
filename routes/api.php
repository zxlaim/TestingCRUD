<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AkademikController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::apiResource('users', UserController::class);

    Route::get('akademik', [AkademikController::class, 'index']);
    Route::get('akademik/name/{name}', [AkademikController::class, 'GetDatabyName']);
    Route::get('akademik/nim/{nim}', [AkademikController::class, 'GetDatabyNim']);
    Route::get('akademik/ymd/{ymd}', [AkademikController::class, 'GetDatabyYmd']);
});


