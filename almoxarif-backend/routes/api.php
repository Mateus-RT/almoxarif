<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SuapController;

Route::post('/login', [SuapController::class, 'login']);
Route::get('/me', [SuapController::class, 'me']);
