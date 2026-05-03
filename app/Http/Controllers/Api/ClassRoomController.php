<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ClassRoom;
use App\Http\Requests\StoreClassRoomRequest;
use App\Http\Resources\ClassRoomResource;
use Illuminate\Http\Request;

class ClassRoomController extends Controller
{
    public function index()
    {
        return ClassRoomResource::collection(ClassRoom::with('students')->get());
    }

    public function store(StoreClassRoomRequest $request)
    {
        $class = ClassRoom::create($request->validated());
        return new ClassRoomResource($class);
    }

    public function show(ClassRoom $classRoom)
    {
        return new ClassRoomResource($classRoom->load('students'));
    }

    public function update(Request $request, ClassRoom $classRoom)
    {
        $data = $request->validate([
            'nome' => 'sometimes|string|max:255',
            'slug' => 'sometimes|string|unique:class_rooms,slug,' . $classRoom->id,
            'data_inizio' => 'sometimes|date',
            'data_fine' => 'sometimes|date|after:data_inizio',
        ]);
        $classRoom->update($data);
        return new ClassRoomResource($classRoom);
    }

    public function destroy(ClassRoom $classRoom)
    {
        $classRoom->delete();
        return response()->json(['message' => 'Record rimosso logicamente'], 204);
    }
}
