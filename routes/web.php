<?php

use App\Http\Controllers\UserController;
use App\Models\Career;
use Illuminate\Support\Facades\Route;


Route::get('/',function(){
    $careers = Career::all();
    return view('register',compact('careers'));
});


Route::get('/register', [UserController::class, 'create'])->name('register');
Route::post('/register', [UserController::class, 'store']);
