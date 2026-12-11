<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with('student')
            ->where('user_id', auth()->id())
            ->get();
        return response()->json(['success' => true, 'data' => $attendances], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'date' => 'required|date',
            'status' => 'required|in:present,absent,late',
        ]);

        $validated['user_id'] = auth()->id();

        $attendance = Attendance::create($validated);
        return response()->json([
            'success' => true,
            'message' => 'Attendance recorded',
            'data' => $attendance
        ], 201);
    }

    public function report()
    {
        $report = Attendance::where('user_id', auth()->id())
            ->selectRaw('student_id, status, COUNT(*) as total')
            ->groupBy('student_id', 'status')
            ->with('student')
            ->get();

        return response()->json(['success' => true, 'data' => $report], 200);
    }
}