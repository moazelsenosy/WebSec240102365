<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome'); 
});

Route::get('/evennumbers', function () {
    return view('evennumbers'); 
});

Route::get('/primenumbers', function () {
    return view('primenumbers'); 
});

Route::get('/multiplication/{j}', function ($j) {
    return view('multiplication', compact('j'));
});