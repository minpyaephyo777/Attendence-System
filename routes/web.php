<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ClassRoomController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ContactController;


// ===== Welcome Page =====
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// ===== Dashboard =====
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// ===== Students, Classes, Attendance =====
Route::middleware('auth')->group(function () {
    Route::resource('students', StudentController::class);
    Route::resource('class-rooms', ClassRoomController::class);
    Route::resource('attendances', AttendanceController::class);
    Route::get('reports', [AttendanceController::class, 'report'])->name('reports.index');
});

// ===== Profile =====
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== Contact Form =====
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

// ===== Weather API Proxy =====
Route::get('/api/weather', function (\Illuminate\Http\Request $request) {
    $lat = $request->query('lat', 16.8409);
    $lng = $request->query('lng', 96.1735);
    $apiKey = env('OPENWEATHER_API_KEY');

    if (!$apiKey) {
        return response()->json(['error' => 'API key not configured'], 500);
    }

    try {
        $response = Http::timeout(10)->get(
            'https://api.openweathermap.org/data/2.5/weather',
            ['lat' => $lat, 'lon' => $lng, 'appid' => $apiKey, 'units' => 'metric']
        );

        if ($response->failed()) {
            return response()->json([
                'error' => 'Weather API error',
                'status' => $response->status(),
                'body' => $response->json(),
            ], 500);
        }

        return $response->json();
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Weather service unavailable',
            'message' => $e->getMessage(),
        ], 500);
    }
})->name('api.weather');

require __DIR__.'/auth.php';

Route::get('/contact', function () {
    return view('contact'); // Assuming the file is resources/views/contact.blade.php
})->name('contact');