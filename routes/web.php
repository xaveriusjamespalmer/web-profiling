<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');;

Route::get('/home', function () {
    return view('home');
})->name('home');;

Route::get('/projects', function () {
    return view('projects');
})->name('projects');;

Route::get('/resume', function () {
    return view('resume');
})->name('resume');;

Route::get('/contact', function () {
    return view('contact');
})->name('contact');;
