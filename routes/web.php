<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Auth\LoginController;


Route::get('/login',[LoginController::class,'index'])->middleware('guest')->name('login');

Route::post('/login',[LoginController::class,'store']);

Route::delete('logout',[loginController::class,'destroy']);

Route::get('dashboard',function(){
    return view('dashboard');

})->middleware('auth');
