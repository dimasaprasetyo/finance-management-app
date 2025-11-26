<?php

use Illuminate\Support\Facades\Route;

Route::post('login', [App\Http\Controllers\API\Admin\Auth\AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    require __DIR__ . '/auth/auth.php';
});
