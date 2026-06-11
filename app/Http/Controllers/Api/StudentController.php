<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\StudentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function __construct(private StudentService $students) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => array_map(fn ($s) => $s->toArray(), $this->students->all()),
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $student = $this->students->find($id);
        abort_unless($student, 404, 'Student not found.');

        return response()->json(['data' => $student->toArray()]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email'],
            'student_number' => ['nullable', 'string', 'max:50'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
        ]);

        $id = $this->students->create($data);

        return response()->json(['data' => $this->students->find($id)->toArray()], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        abort_unless($this->students->find($id), 404, 'Student not found.');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email,' . $id],
            'student_number' => ['nullable', 'string', 'max:50'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
        ]);

        $this->students->update($id, $data);

        return response()->json(['data' => $this->students->find($id)->toArray()]);
    }

    public function destroy(int $id): JsonResponse
    {
        abort_unless($this->students->find($id), 404, 'Student not found.');

        $this->students->delete($id);

        return response()->json(['message' => 'Student deleted.']);
    }
}
