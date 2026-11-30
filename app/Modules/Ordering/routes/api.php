
<?php

use App\Modules\Ordering\Controllers\OrderApiController;
use Illuminate\Support\Facades\Route;

Route::middleware(['api', 'auth:sanctum'])
    ->prefix('api/orders')
    ->name('api.orders.')
    ->group(function () {
        Route::get('/', [OrderApiController::class, 'index'])
            ->name('index');

        Route::get('/{id}/status', [OrderApiController::class, 'status'])
            ->whereNumber('id')
            ->name('status');
    });
