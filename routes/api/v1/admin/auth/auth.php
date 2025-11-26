<?php

use Illuminate\Support\Facades\Route;

Route::get('user-session-information', [App\Http\Controllers\API\Admin\Auth\AuthController::class, 'userSessionInformation']);
