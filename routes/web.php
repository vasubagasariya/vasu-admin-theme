<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('vasu-theme::login');
})->name('login');

Route::get('/dashboard', function () {
    return view('vasu-theme::dashboard');
})->name('dashboard');

Route::get('/table', function () {
    return view('vasu-theme::table');
})->name('table');
