<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;
use App\Http\Controllers\UserConroller;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    Route::get('/index',['UserController::class','index']);
    Route::post('/add',['UserController::class','store']);
    Route::get('/user/{id}',['UserController::class','show']);
    Route::put('/update/{$id}',['Usercontroller::class','update']);
    Route::delete('/user/{$id}',['Usercontroller::class','destroy']);
    return $request->user();
});

