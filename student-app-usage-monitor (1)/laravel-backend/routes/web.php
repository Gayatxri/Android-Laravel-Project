<?php

use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth.basic')->prefix('admin')->group(function () {
    Route::get('/report', [ReportController::class, 'index'])->name('admin.report');
    Route::post('/report/download', [ReportController::class, 'download'])->name('admin.report.download');
});
