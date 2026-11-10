<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ClassRoomController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Attendance System Routes
    Route::resource('class-rooms', ClassRoomController::class);
    Route::resource('students', StudentController::class);
    Route::resource('attendances', AttendanceController::class);

    // Reports Route
    Route::get('/reports', [AttendanceController::class, 'report'])->name('reports.index');
});

require __DIR__.'/auth.php';