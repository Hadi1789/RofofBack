<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\Auth\LoginController;

Route::prefix('/V1')->group(function(){
    Route::post('/register',[RegisterController::class,'store']);
    Route::post('/login',[LoginController::class,'store'])->name('login');
    Route::delete('/deleteAccount',[RegisterController::class,'destroy'])->middleware('auth:sanctum');
    Route::delete('/logout',[LoginController::class,'destroy'])->middleware('auth:sanctum');


});



