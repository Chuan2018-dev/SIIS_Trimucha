<?php

namespace App\Http\Controllers;

use App\Services\GreetingService;
use App\Services\MathService;
use App\Services\InfoService;
use App\Services\LoggerService;

class ComponentDemoController extends Controller
{
    protected $greeting;
    protected $math;
    protected $info;
    protected $logger;

    public function __construct(
        GreetingService $greeting,
        MathService $math,
        InfoService $info,
        LoggerService $logger
    ) {
        $this->greeting = $greeting;
        $this->math = $math;
        $this->info = $info;
        $this->logger = $logger;
    }

    public function show()
    {
        return response()->json([
            'greeting' => $this->greeting->sayHello("Student"),
            'math_add' => $this->math->add(10, 20),
            'math_multiply' => $this->math->multiply(5, 3),
            'info' => $this->info->getAppInfo(),
            'logger' => $this->logger->log("Demo Component Accessed")
        ]);
    }
}
