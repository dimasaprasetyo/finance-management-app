<?php

use Illuminate\Support\Facades\Route;

Route::prefix('{version}')
    ->middleware(['client.compat'])
    ->group(function () {

        $version = request()->route('version') ?? 'v1';

        $clients = ['admin'];

        foreach ($clients as $client) {
            $path = base_path("routes/api/{$version}/{$client}/{$client}.php");

            if (file_exists($path)) {
                Route::prefix($client)->group(function () use ($path) {
                    require $path;
                });
            }
        }
    });
