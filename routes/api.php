<?php

use App\Http\Controllers\Api\AssetController;
use App\Http\Controllers\Api\DamageReportController;
use App\Http\Controllers\Api\MaintenanceLogController;
use App\Http\Controllers\Api\MaintenanceTaskController;
use App\Http\Controllers\Api\SparePartController;
use App\Http\Controllers\Api\WarehouseController;
use App\Http\Controllers\Api\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index']);

Route::apiResource('assets', AssetController::class);
Route::apiResource('spare-parts', SparePartController::class);
Route::apiResource('warehouses', WarehouseController::class);
Route::put('warehouses/{warehouse}/stock', [WarehouseController::class, 'updateStock']);

Route::get('maintenance/tasks/today', [MaintenanceTaskController::class, 'today']);
Route::apiResource('maintenance-tasks', MaintenanceTaskController::class);

Route::get('maintenance-logs', [MaintenanceLogController::class, 'index']);
Route::post('maintenance-logs', [MaintenanceLogController::class, 'store']);
Route::get('maintenance-logs/{maintenanceLog}', [MaintenanceLogController::class, 'show']);

Route::get('damage-reports', [DamageReportController::class, 'index']);
Route::get('damage-reports/{id}', [DamageReportController::class, 'show']);