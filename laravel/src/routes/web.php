<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\UrlController;

Route::get('/{url_key}', [UrlController::class, 'redirect']);
