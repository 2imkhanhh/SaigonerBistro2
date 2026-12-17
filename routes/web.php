<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'public.home')->name('home');
Route::view('/menu', 'public.menu')->name('menu');
Route::view('/take-away', 'public.take-away')->name('take-away');
Route::view('/kontakt', 'public.kontakt')->name('kontakt');
