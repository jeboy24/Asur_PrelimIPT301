<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/departments', function () {
    return view('departments');
});

Route::get('/courses', function () {
    return view('courses');
});

Route::get('/faculty', function () {
    return view('faculty');
});