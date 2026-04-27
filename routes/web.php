<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/ingresos', function () {
    return view('income');
})->name('income');

Route::get('/egresos', function () {
    return view('expenses');
})->name('expenses');