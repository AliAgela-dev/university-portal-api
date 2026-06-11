<?php

use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\EnrollmentController;
use App\Http\Controllers\Api\ProfessorController;
use App\Http\Controllers\Api\StudentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| University Portal — JSON REST API
|--------------------------------------------------------------------------
| Everything here is automatically prefixed with /api and returns JSON.
| Route::apiResource() registers the five standard endpoints per resource:
|
|   GET     /api/{resource}        index    (list all)
|   POST    /api/{resource}        store    (create)
|   GET     /api/{resource}/{id}   show     (read one)
|   PUT     /api/{resource}/{id}   update   (replace)
|   DELETE  /api/{resource}/{id}   destroy  (delete)
*/

// API root — a quick directory of the available resources.
Route::get('/', fn () => response()->json([
    'name' => 'University Portal API',
    'version' => '1.0.0',
    'resources' => [
        'departments' => url('/api/departments'),
        'students' => url('/api/students'),
        'courses' => url('/api/courses'),
        'professors' => url('/api/professors'),
        'enrollments' => url('/api/enrollments'),
    ],
]));

Route::apiResource('departments', DepartmentController::class);
Route::apiResource('students', StudentController::class);
Route::apiResource('courses', CourseController::class);
Route::apiResource('professors', ProfessorController::class);
Route::apiResource('enrollments', EnrollmentController::class);
