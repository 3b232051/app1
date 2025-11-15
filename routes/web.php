<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('r2', function () {
    return 'Hello World!';
});

Route::get("home/{name}", function($name) {
    return 'hello, ' .$name;
});