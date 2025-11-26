<?php

use App\Http\Controllers\Auth\User\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('user')->group(function () {
    Route::post('', [UserController::class, 'store'])->name('user.store');
    Route::get('', [UserController::class, 'index'])->name('user.index');
});
