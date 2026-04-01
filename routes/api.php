<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReadingController;

Route::get('/readings', [ReadingController::class, 'index']);
Route::post('/readings', [ReadingController::class, 'store']);