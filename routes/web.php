<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\dashboard\Analytics;

require __DIR__ . '/web/auth/login.php';
require __DIR__ . '/template.php';
require __DIR__ . '/test.php';

Route::middleware('auth')->group(function () {
    Route::get('/dashboard-analytics', [Analytics::class, 'index'])->name('dashboard-analytics');
    require __DIR__ . '/web/auth/auth.php';
});
