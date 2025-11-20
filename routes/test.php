<?php

use App\Http\Controllers\TestingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('get', function (Request $request) {
    $user = app('GetUserService')->execute([]);
    return $user;
});

Route::get('store', function (Request $request) {
    $user = app('StoreUserService')->execute([
        'email' => 'master_admin@wangun.co',
        'password' => 'wangun',
        'password_confirmation' => 'wangun'
    ]);
    return $user;
});

Route::get('/testing', [TestingController::class, 'index']);

Route::get('/store', [TestingController::class, 'storeWallet']);
