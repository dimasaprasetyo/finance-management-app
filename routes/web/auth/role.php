<?php

use App\Http\Controllers\Auth\Role\RoleController;
use Illuminate\Support\Facades\Route;

Route::get('role', [RoleController::class, 'index'])->name('role.index');
