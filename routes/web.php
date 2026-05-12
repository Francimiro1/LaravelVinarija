<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VinoController;

Route::resource('vina', VinoController::class);

Route::get('/', function () {
    return view('welcome');
});
