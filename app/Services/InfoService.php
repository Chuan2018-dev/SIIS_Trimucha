<?php

namespace App\Services;

class InfoService
{
    public function getAppInfo()
    {
        return [
            'app_name' => 'Activity 2 Component Integration',
            'version' => '1.0',
            'developer' => 'Your Name Here'
        ];
    }
}
