
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\RoomTypeApiController;

// AUTHENTICATION
Route::post('/login', [AuthApiController::class, 'login']);
// ROUTE YANG MEMBUTUHKAN TOKEN
Route::middleware('auth:sanctum')->group(function () {
   
 Route::post('/register-admin', [AuthApiController::class, 'registerAdmin']);
    Route::post('/logout', [AuthApiController::class, 'logout']);

    // CRUD TIPE KAMAR
    Route::get('/room-types', [RoomTypeApiController::class, 'index']);
    Route::post('/room-types', [RoomTypeApiController::class, 'store']);
    Route::get('/room-types/{id}', [RoomTypeApiController::class, 'show']);
    Route::put('/room-types/{id}', [RoomTypeApiController::class, 'update']);
    Route::delete('/room-types/{id}', [RoomTypeApiController::class, 'destroy']);

});
