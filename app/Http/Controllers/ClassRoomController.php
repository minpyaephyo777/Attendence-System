<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use Illuminate\Http\Request;

class ClassRoomController extends Controller
{
    public function index()
{
    $classRooms = ClassRoom::where('user_id', auth()->id())->latest()->paginate(10);
    return view('class-rooms.index', compact('classRooms'));
}


    public function create()
    {
        return view('class-rooms.create');
    }

    public function store(Request $request)
{
    $request->validate(['name' => 'required|string|max:255']);
    ClassRoom::create([
        'name' => $request->name,
        'user_id' => auth()->id(),
    ]);
    return redirect()->route('class-rooms.index')->with('success', 'Class created successfully.');
}

    public function show(ClassRoom $classRoom)
    {
        return view('class-rooms.show', compact('classRoom'));
    }

    public function edit(ClassRoom $classRoom)
    {
        return view('class-rooms.edit', compact('classRoom'));
    }

    public function update(Request $request, ClassRoom $classRoom)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $classRoom->update($request->all());
        return redirect()->route('class-rooms.index')->with('success', 'Class updated successfully.');
    }

    public function destroy(ClassRoom $classRoom)
    {
        $classRoom->delete();
        return redirect()->route('class-rooms.index')->with('success', 'Class deleted successfully.');
    }
}
