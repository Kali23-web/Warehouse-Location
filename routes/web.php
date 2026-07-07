<?php

use App\Http\Controllers\WarehouseTrackingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WarehouseTrackingController::class, 'index'])
    ->name('warehouse-tracking.index');

Route::get('/warehouse-tracking/export', [WarehouseTrackingController::class, 'exportCsv'])
    ->name('warehouse-tracking.export');
