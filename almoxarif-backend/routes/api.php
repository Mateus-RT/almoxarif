<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SuapController;

Route::post('/login', [SuapController::class, 'login']);
Route::get('/me', [SuapController::class, 'me']);

use App\Http\Controllers\AuthController;
Route::post('/login-teste', [AuthController::class, 'loginTeste']);
