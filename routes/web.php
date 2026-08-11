<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Include auth routes scaffolded by Breeze-like setup
require __DIR__.'/auth.php';
