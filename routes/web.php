<?php

use App\Http\Controllers\Notecontroller;
use App\Http\Controllers\Usercontroller;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::post('/login',[Usercontroller::class,'verifyUser']);
Route::post('/register',[Usercontroller::class,'registerUser']);
Route::post('/notes',[Notecontroller::class,'show'] );
Route::get('/notes', [Notecontroller::class,'create']);
Route::post('/notes',[Notecontroller::class,'store']);
Route::get('/notes/{id}',[Notecontroller::class,'edit']);
Route::post('/notes/{id}',[Notecontroller::class,'update']);
Route::delete('/notes/{id}',[Notecontroller::class,'destroy']);

