<?php

use App\Http\Controllers\Auth\Role\RoleController;
use Illuminate\Support\Facades\Route;

Route::prefix('role')->group(function () {
    Route::post('', [RoleController::class, 'store'])->name('role.store');
    Route::put('{role_uuid}', [RoleController::class, 'edit'])->name('role.edit');
    Route::delete('', [RoleController::class, 'delete'])->name('role.delete');
    Route::get('', [RoleController::class, 'index'])->name('role.index');
});
