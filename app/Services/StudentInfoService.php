<?php

namespace App\Services;

class StudentInfoService
{
    public function getStudents()
    {
        return [
            ['id' => 1, 'name' => 'John Doe', 'course' => 'BSIT'],
            ['id' => 2, 'name' => 'Maria Santos', 'course' => 'BSCS'],
            ['id' => 3, 'name' => 'Pedro Cruz', 'course' => 'BSIS'],
        ];
    }
}
