<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
     return redirect()->route('admin.login-Form');
});

Route::get('/login', function () {
    return redirect()->route('admin.login-Form');
})->name('login');


require __DIR__.'/admin.php';