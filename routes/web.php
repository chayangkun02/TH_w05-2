<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BuildingController;
use App\Http\Controllers\ShuttleVehicleController; // <-- เพิ่มบรรทัดนี้ครับ

Route::get('/', function () {
    return view('welcome');
});

Route::get('/shuttle-vehicle', [ShuttleVehicleController::class, 'index']);
Route::get('/building', [BuildingController::class, 'index']);