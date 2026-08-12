<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::view('acompanhadas', 'followed')
    ->middleware(['auth', 'verified'])
    ->name('followed');

require __DIR__.'/auth.php';
