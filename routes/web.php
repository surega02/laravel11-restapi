<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PostWebController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('posts', PostWebController::class);
