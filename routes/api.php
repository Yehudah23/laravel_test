<?php

use App\Http\Controllers\Notecontroller;
use App\Http\Controllers\Usercontroller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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
    return $request->user();
});
Route::post('/notes',[Notecontroller::class,'show'] );
Route::get('/notes', [Notecontroller::class,'create']);
Route::post('/notes',[Notecontroller::class,'store']);
Route::get('/notes/{id}',[Notecontroller::class,'edit']);
Route::post('/notes/{id}',[Notecontroller::class,'update']);
Route::delete('/notes/{id}',[Notecontroller::class,'destroy']);
Route::get('/notes', [Notecontroller::class,'makeNote']);
Route::post('/notes',[Notecontroller::class,'storeNote'] );
Route::post('/login',[Usercontroller::class,'verifyUser']);
Route::post('/register',[Usercontroller::class,'registerUser']);
