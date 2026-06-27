<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiController;
use App\Http\Controllers\DestinationController;

//Open Routes

// Route::post('register',[ApiController::class,'register']);
// //http://127.0.0.1:8000/register

// Route::post('login',[ApiController::class,'login']);

//Protected Routes

Route::group([
    "middleware" => ['auth:sanctum']
], function () {

    Route::resource('destinations', DestinationController::class);
    Route::get('logout', [ApiController::class, 'logout']);
});


/* 
Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
}); */
