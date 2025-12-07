<?php

namespace App\Http\Controllers;

use App\Services\MessageService;
use App\Services\StudentInfoService;
use App\Services\GradeService;

class IntegrationController extends Controller
{
    public function systemMessage(MessageService $service)
    {
        return response()->json($service->getMessage());
    }

    public function students(StudentInfoService $service)
    {
        return response()->json($service->getStudents());
    }

    public function studentGrades($id, GradeService $service)
    {
        return response()->json($service->getGrades($id));
    }

    public function secureStudents(StudentInfoService $service)
    {
        return response()->json([
            'message' => 'Secure Access Granted',
            'students' => $service->getStudents()
        ]);
    }
}
