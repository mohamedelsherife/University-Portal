<?php

use Illuminate\Support\Facades\Route;
// login route
Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::post('/', function () {
    return redirect()->route('layouts');
});

Route::get('/layout', function () {
    return view('layouts.app');
})->name('layouts');
//write your route under this comment
