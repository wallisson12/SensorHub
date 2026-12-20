<?php

use Illuminate\Support\Facades\Route;

// Http, url and controller

Route::get('/', function () {
    return view('welcome');
});
