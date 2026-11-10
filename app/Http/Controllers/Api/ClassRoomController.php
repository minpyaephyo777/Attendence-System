<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ClassRoom;
use Illuminate\Http\Request;

class ClassRoomController extends Controller
{
    public function index()
    {
        $classRooms = ClassRoom::with('students')->get();
        return response()->json(['success' => true, 'data' => $classRooms], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);
        $classRoom = ClassRoom::create($validated);
        return response()->json(['success' => true, 'data' => $classRoom], 201);
    }
}