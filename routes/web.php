<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;


Route::get('/', function(){ return view('welcome'); })->name('home');

Route::get('/login/{role}', [AuthController::class,'showLoginByRole'])->name('login.role');
Route::post('/login', [AuthController::class,'login'])->name('login.post');
Route::get('/logout', [AuthController::class,'logout'])->name('logout');

Route::middleware('auth')->group(function(){
    Route::get('/dashboard', function(){
        $role = auth()->user()->role;
        return view('dashboard', compact('role'));
    })->name('dashboard');
});
Route::get('/welcome1', function () {
    return view('welcome1'); // nama file welcome1.blade.php
});