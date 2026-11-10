<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\ClassRoomController;

// Public routes (login မလုပ်ဘဲ ခေါ်လို့ရ)
Route::post('/login', [AuthController::class, 'login']);

// Protected routes (login လုပ်ပြီး token လိုအပ်)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [AuthController::class, 'logout']);

    // Students API
    Route::get('/students', [StudentController::class, 'index']);
    Route::get('/students/{id}', [StudentController::class, 'show']);
    Route::post('/students', [StudentController::class, 'store']);
    Route::put('/students/{id}', [StudentController::class, 'update']);
    Route::delete('/students/{id}', [StudentController::class, 'destroy']);

    // ClassRooms API
    Route::get('/class-rooms', [ClassRoomController::class, 'index']);
    Route::post('/class-rooms', [ClassRoomController::class, 'store']);

    // Attendance API
    Route::get('/attendances', [AttendanceController::class, 'index']);
    Route::post('/attendances', [AttendanceController::class, 'store']);
    Route::get('/attendances/report', [AttendanceController::class, 'report']);
});