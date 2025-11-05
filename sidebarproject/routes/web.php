<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'dashboard')->name('dashboard');
Route::view('/users', 'users.index')->name('users.index');
Route::view('/settings', 'settings')->name('settings');




