<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\RegisterController;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\CategoryController;
use App\Policies\AppPolicy;

Route::prefix('/V1')->group(function(){
    Route::post('/register',[RegisterController::class,'store']);
    Route::post('/login',[LoginController::class,'store']);
    Route::delete('/deleteAccount',[RegisterController::class,'destroy'])->middleware('auth:sanctum');
    Route::delete('/logout',[LoginController::class,'destroy'])->middleware('auth:sanctum');

    Route::post('/books/order',[OrderController::class,'order'])->middleware(['auth:sanctum']);
    Route::post('/books',[BookController::class,'store'])->middleware(['auth:sanctum','can:Admin']);
    Route::get('/books/search',[BookController::class,'search']);
    Route::get('/books/category',[CategoryController::class,'showAvailabelBookCategory']);
    Route::get('/books/{id}',[BookController::class,'showInfo']);
    Route::get('/orders/',[OrderController::class,'index'])->middleware(['auth:sanctum']);

    Route::middleware(['auth:sanctum'])->get('/user',function(Request $request){return $request->user();});
});



