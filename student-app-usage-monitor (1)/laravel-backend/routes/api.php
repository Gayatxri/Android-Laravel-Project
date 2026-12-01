<?php

use App\Http\Controllers\ApiController;
use Illuminate\Support\Facades\Route;

Route::post('/logs/store', [ApiController::class, 'store'])
    ->middleware('verify.monitor.key');
