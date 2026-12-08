<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name("home");




// later -------
Route::get('/majors', function () {

    return view("client.pages.majors");

})->name("majors");

Route::get('/doctor', function () {

    return view("client.pages.doctors");

})->name("doctors");

Route::get('/login', function () {

    return view("client.pages.login");

})->name("login");

Route::get('/register', function () {

    return view("client.pages.register");

})->name("register");

Route::get('/contact', function () {

    return view("client.pages.contact");

})->name("contact");
