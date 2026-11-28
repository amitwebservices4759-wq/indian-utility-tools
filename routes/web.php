<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/all-tools', function () {
    return view('pages.all-tools');
})->name('all-tools');

Route::get('/categories', function () {
    return view('pages.categories');
})->name('categories');

Route::get('/categories/calculators', function () {
    return view('pages.categories.calculators');
})->name('categories.calculators');

Route::get('/about', function () {
    return view('pages.about');
})->name('about');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');