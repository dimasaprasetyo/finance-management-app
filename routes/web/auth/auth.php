<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::post('do-logout', [LoginController::class, 'doLogout'])->name('do-logout');

Route::prefix('user-management')->group(function () {
    require __DIR__ . '/role.php';
    require __DIR__ . '/user.php';
});
