<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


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

Route::post('register',[AuthController::class,'register']);
Route::post('login', [AuthController::class, 'login']);
Route::middleware(['auth:api'])->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/users', [UserController::class, 'index']);
    Route::put('/users/{user}', [UserController::class, 'update'])->middleware('can:update,user');

});


Route::middleware(['auth:api'])->group(function () {
Route::put('/profile', [UserController::class, 'updateProfile'])->middleware('permission:update-profile');
 Route::post('/profile/avatar', [UserController::class, 'uploadAvatar'])->middleware('permission:upload-avatar');
 Route::get('/media/download/{media}', [UserController::class, 'download'])
    ->name('media.download');
});

