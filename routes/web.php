<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
})->name('home');

Route::get('/overview', function () {
    return view('overview');
})->name('overview');

Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');
