<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;

Route::apiResource('products', ProductController::class);
Route::post('/orders', [OrderController::class, 'store']);