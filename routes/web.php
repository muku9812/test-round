<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/denied', function () {
    return view('denied');
})->name('denied');
