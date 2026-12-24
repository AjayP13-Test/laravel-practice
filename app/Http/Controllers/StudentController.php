<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    // Get all students
    public function index()
    {
        return response()->json(Student::all());
    }

    // Store student
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students',
            'phone' => 'nullable',
            'course' => 'required'
        ]);

        $student = Student::create($request->all());

        return response()->json([
            'message' => 'Student created successfully',
            'data' => $student
        ], 201);
    }

    // Get single student
    public function show($id)
    {
        $student = Student::findOrFail($id);

        return response()->json($student);
    }

    // Update student
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students,email,' . $id,
            'phone' => 'nullable',
            'course' => 'required'
        ]);

        $student->update($request->all());

        return response()->json([
            'message' => 'Student updated successfully',
            'data' => $student
        ]);
    }

    // Delete student
    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        $student->delete();

        return response()->json([
            'message' => 'Student deleted successfully'
        ]);
    }
}