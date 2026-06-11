<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\EnrollmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function __construct(private EnrollmentService $enrollments) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => array_map(fn ($e) => $e->toArray(), $this->enrollments->all()),
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $enrollment = $this->enrollments->find($id);
        abort_unless($enrollment, 404, 'Enrollment not found.');

        return response()->json(['data' => $enrollment->toArray()]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'grade' => ['nullable', 'string', 'max:5'],
        ]);

        $id = $this->enrollments->create($data);

        return response()->json(['data' => $this->enrollments->find($id)->toArray()], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        abort_unless($this->enrollments->find($id), 404, 'Enrollment not found.');

        $data = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'grade' => ['nullable', 'string', 'max:5'],
        ]);

        $this->enrollments->update($id, $data);

        return response()->json(['data' => $this->enrollments->find($id)->toArray()]);
    }

    public function destroy(int $id): JsonResponse
    {
        abort_unless($this->enrollments->find($id), 404, 'Enrollment not found.');

        $this->enrollments->delete($id);

        return response()->json(['message' => 'Enrollment deleted.']);
    }
}
