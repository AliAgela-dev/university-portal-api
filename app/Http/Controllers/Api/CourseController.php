<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CourseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function __construct(private CourseService $courses) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => array_map(fn ($c) => $c->toArray(), $this->courses->all()),
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $course = $this->courses->find($id);
        abort_unless($course, 404, 'Course not found.');

        return response()->json(['data' => $course->toArray()]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'course_code' => ['required', 'string', 'max:20', 'unique:courses,course_code'],
            'credit_hours' => ['required', 'integer', 'min:1', 'max:12'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
        ]);

        $id = $this->courses->create($data);

        return response()->json(['data' => $this->courses->find($id)->toArray()], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        abort_unless($this->courses->find($id), 404, 'Course not found.');

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'course_code' => ['required', 'string', 'max:20', 'unique:courses,course_code,' . $id],
            'credit_hours' => ['required', 'integer', 'min:1', 'max:12'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
        ]);

        $this->courses->update($id, $data);

        return response()->json(['data' => $this->courses->find($id)->toArray()]);
    }

    public function destroy(int $id): JsonResponse
    {
        abort_unless($this->courses->find($id), 404, 'Course not found.');

        $this->courses->delete($id);

        return response()->json(['message' => 'Course deleted.']);
    }
}
