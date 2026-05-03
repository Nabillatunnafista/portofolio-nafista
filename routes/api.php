<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PortofolioApiController;

// Agar tidak 404 saat kamu ketik /api/portfolio atau /api/portofolio
Route::get('/portfolio', [PortofolioApiController::class, 'index']);
Route::get('/portofolio', [PortofolioApiController::class, 'index']);

Route::get('/profile', [PortofolioApiController::class, 'index']); 
Route::get('/about', [PortofolioApiController::class, 'index']);