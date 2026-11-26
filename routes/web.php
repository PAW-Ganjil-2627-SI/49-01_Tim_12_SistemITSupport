<?php

use App\Http\Controllers\TeknisiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('teknisi', TeknisiController::class)
    ->parameters(['teknisi' => 'teknisi']);