<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Http\Resources\StudentResource;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        return StudentResource::collection(Student::with('classRoom')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'class_room_id' => 'required|exists:class_rooms,id',
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'matricola' => 'required|string|size:10|unique:students,matricola',
            'anno_corso' => 'required|integer|min:1|max:5',
        ]);
        $student = Student::create($data);
        return new StudentResource($student->load('classRoom'));
    }

    public function show(Student $student)
    {
        return new StudentResource($student->load('classRoom'));
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'email' => 'sometimes|email|unique:students,email,' . $student->id,
            'matricola' => 'sometimes|string|size:10|unique:students,matricola,' . $student->id,
            'class_room_id' => 'sometimes|exists:class_rooms,id'
        ]);
        $student->update($data);
        return new StudentResource($student);
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return response()->json(['message' => 'Record rimosso logicamente'], 204);
    }
}
