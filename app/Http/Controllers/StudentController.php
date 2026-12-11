<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\ClassRoom;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
    $students = Student::with(['classRoom', 'attendances'])
        ->where('user_id', auth()->id())
        ->latest()
        ->paginate(10);
    return view('students.index', compact('students'));
    }

public function create()
{
    $classRooms = ClassRoom::where('user_id', auth()->id())->get();
    return view('students.create', compact('classRooms'));
}

public function store(Request $request)
{
    $request->validate([
        'student_code' => 'required|string|max:50|unique:students,student_code',
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:students,email',
        'class_room_id' => 'required|exists:class_rooms,id',
    ]);
    Student::create([
        'student_code' => $request->student_code,
        'name' => $request->name,
        'email' => $request->email,
        'class_room_id' => $request->class_room_id,
        'user_id' => auth()->id(),
    ]);
    return redirect()->route('students.index')->with('success', 'Student added successfully.');
}
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $classRooms = ClassRoom::all();
        return view('students.edit', compact('student', 'classRooms'));
    }

    public function update(Request $request, Student $student)
{
    $request->validate([
        'student_code' => 'required|string|max:50|unique:students,student_code,' . $student->id,
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:students,email,' . $student->id,
        'class_room_id' => 'required|exists:class_rooms,id',
    ]);
    $student->update([
        'student_code' => $request->student_code,
        'name' => $request->name,
        'email' => $request->email,
        'class_room_id' => $request->class_room_id,
    ]);
    return redirect()->route('students.index')->with('success', 'Student updated successfully.');
}

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }
}