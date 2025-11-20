<?php

use Illuminate\Support\Facades\Route;

Route::prefix('user-management')->group(function () {
    require __DIR__ . '/role.php';
});
