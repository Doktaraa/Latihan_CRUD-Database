<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FruitController; // <- Import controller baru

Route::get('/', function () {
    return redirect()->route('fruits.index'); // <- Redirect ke 'fruits.index'
});

// Route diubah ke 'fruits' dan 'FruitController'
Route::resource('fruits', FruitController::class);