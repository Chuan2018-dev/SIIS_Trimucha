<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // GET /api/students
    public function index()
    {
        return response()->json([
            ['id' => 1, 'name' => 'John Doe', 'course' => 'BSIT'],
            ['id' => 2, 'name' => 'Maria Santos', 'course' => 'BSIS'],
            ['id' => 3, 'name' => 'Kevin Reyes', 'course' => 'BSCS'],
        ]);
    }

    // GET /api/students/{id}
    public function show($id)
    {
        $students = [
            1 => ['id' => 1, 'name' => 'John Doe', 'course' => 'BSIT'],
            2 => ['id' => 2, 'name' => 'Maria Santos', 'course' => 'BSIS'],
            3 => ['id' => 3, 'name' => 'Kevin Reyes', 'course' => 'BSCS'],
        ];

        if (!isset($students[$id])) {
            return response()->json(['error' => 'Student not found'], 404);
        }

        return response()->json($students[$id]);
    }
}
