<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return 'Hello, Sana';
});

Route::get('/user/{name}', function ($name) {
    return "Nama Saya, $name";
});

Route::get('/greet/{name?}', function ($name = 'Guest') {
    return "Halo, $name";
});

Route::get('/profile', function () {
    return view('profile');
});

Route::get('/about', function () {
    return view ('about', ['name' => 'Minatozaki Sana']);
});

Route::get('/home', function () {
    return 'Halo, Selamat Datang di Home Page';
})->name('home.page');