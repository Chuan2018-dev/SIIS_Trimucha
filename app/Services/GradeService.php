<?php

namespace App\Services;

class GradeService
{
    public function getGrades($studentId)
    {
        $grades = [
            1 => ['Math' => 95, 'Science' => 90],
            2 => ['Math' => 88, 'Science' => 82],
            3 => ['Math' => 92, 'Science' => 89],
        ];

        return $grades[$studentId] ?? ['error' => 'No grades found'];
    }
}
