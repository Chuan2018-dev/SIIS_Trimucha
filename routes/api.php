<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\IntegrationController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::get('/students', [StudentController::class, 'index']);
Route::get('/students/{id}', [StudentController::class, 'show']);
Route::get('/system/message', [IntegrationController::class, 'systemMessage']);
Route::get('/students', [IntegrationController::class, 'students']);
Route::get('/students/{id}/grades', [IntegrationController::class, 'studentGrades']);

Route::middleware('checkkey')->get('/secure/students', [IntegrationController::class, 'secureStudents']);