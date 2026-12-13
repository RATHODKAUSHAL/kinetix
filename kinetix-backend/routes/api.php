<?php

declare(strict_types=1);

use App\Http\Controllers\HealthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/health', HealthController::class)->name('health');

Route::get('/user', fn (Request $request) => $request->user())->middleware('auth:sanctum');
