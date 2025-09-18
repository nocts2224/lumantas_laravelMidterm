<?php

use Illuminate\Support\Facades\Route;


// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', function(){
    return view('pages.home');
})->name('home');

Route::get('/about', function(){
    return view('pages.about');
})->name('about');

Route::get('/student', function(){
    return view('pages.students');
})->name('students');
