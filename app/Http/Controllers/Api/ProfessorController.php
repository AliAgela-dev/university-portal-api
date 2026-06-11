<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ProfessorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfessorController extends Controller
{
    public function __construct(private ProfessorService $professors) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => array_map(fn ($p) => $p->toArray(), $this->professors->all()),
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $professor = $this->professors->find($id);
        abort_unless($professor, 404, 'Professor not found.');

        return response()->json(['data' => $professor->toArray()]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:professors,email'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
        ]);

        $id = $this->professors->create($data);

        return response()->json(['data' => $this->professors->find($id)->toArray()], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        abort_unless($this->professors->find($id), 404, 'Professor not found.');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:professors,email,' . $id],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
        ]);

        $this->professors->update($id, $data);

        return response()->json(['data' => $this->professors->find($id)->toArray()]);
    }

    public function destroy(int $id): JsonResponse
    {
        abort_unless($this->professors->find($id), 404, 'Professor not found.');

        $this->professors->delete($id);

        return response()->json(['message' => 'Professor deleted.']);
    }
}
