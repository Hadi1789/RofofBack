<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Auth\LoginController;
use App\Http\Controllers\Web\BookController;
use App\Http\Controllers\Web\OrderController;
use App\Http\Controllers\Web\UserController;

Route::get('/login',[LoginController::class,'index'])->middleware('guest')->name('login');

Route::post('/login',[LoginController::class,'store']);

Route::delete('logout',[loginController::class,'destroy']);

Route::get('dashboard',function(){
    return view('dashboard',["user_name"=>request()->user()->name]);

})->middleware('auth');

Route::get('/dashboard/books',[BookController::class,'index'])->middleware('auth');

Route::get('/dashboard/books/create',[BookController::class,'create'])->middleware(['auth','can:Admin']);


Route::post('/dashboard/books',[BookController::class,'store'])->middleware(['auth','can:Admin']);

Route::get('/dashboard/books/{id}',[BookController::class,'show'])->middleware('auth');

Route::get('/dashboard/orders',[OrderController::class,'index'])->middleware('auth');

Route::get('/dashboard/orders/{id}',[OrderController::class,'show'])->middleware(['auth','can:Admin']);

Route::patch('/dashboard/orders/{id}/paymentStatus',[OrderController::class,'update_payment_status'])->middleware(['auth','can:Admin']);

Route::patch('/dashboard/orders/{id}/orderStatus',[OrderController::class,'update_order_status'])->middleware(['auth','can:Admin']);

Route::get('dashboard/books/{id}/editCopies',[BookController::class,'edit_copies'])->middleware(['auth','can:Admin']);


Route::patch('/dashboard/books/{id}/updateCopies',[BookController::class,'update_copies'])->middleware(['auth','can:Admin']);


Route::get('dashboard/bookreport',[BookController::class,'reportNumBook'])->middleware(['auth','can:Admin']);
Route::get('dashboard/orderreport',[OrderController::class,'reportOrderTime'])->middleware(['auth','can:Admin']);

Route::get('dashboard/users',[UserController::class,'index'])->middleware(['auth','can:Admin']);
Route::post('dashboard/users/{id}/chargeWallet',[UserController::class,'chargeWallet'])->middleware(['auth','can:Admin']);