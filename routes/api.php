<?php

use App\Http\Controllers\Api\QuoteDailyController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/daily-quotes', QuoteDailyController::class);
