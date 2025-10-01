<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return response()->json([
            'success' => true,
            'data' => $students,
            'message' => 'Students retrieved successfully'
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'regNumber' => 'required|string|unique:students',
            'course' => 'required|string|max:255',
        ]);

        $student = Student::create($request->all());

        return response()->json([
            'success' => true,
            'data' => $student,
            'message' => 'Student created successfully'
        ], 201);
    }

    public function show(Student $student)
    {
        return response()->json([
            'success' => true,
            'data' => $student,
            'message' => 'Student retrieved successfully'
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'regNumber' => 'sometimes|string|unique:students,regNumber,' . $student->id,
            'course' => 'sometimes|string|max:255',
        ]);

        $student->update($request->all());

        return response()->json([
            'success' => true,
            'data' => $student,
            'message' => 'Student updated successfully'
        ]);
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return response()->json([
            'success' => true,
            'message' => 'Student deleted successfully'
        ]);
    }

    public function getResults()
    {
        $results = [
            [
                'studentName' => 'Doreen Kanini',
                'regNumber' => 'COM/0001/2022',
                'course' => 'Accounting',
                'marks' => 85,
                'grade' => 'A'
            ],
            [
                'studentName' => 'Bleg Adams',
                'regNumber' => 'COM/0002/2022',
                'course' => 'Software Engineering',
                'marks' => 78,
                'grade' => 'B+'
            ]
        ];

        return response()->json([
            'success' => true,
            'data' => $results,
            'message' => 'Student results retrieved successfully'
        ]);
    }
}