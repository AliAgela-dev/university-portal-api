<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DepartmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function __construct(private DepartmentService $departments) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => array_map(fn ($d) => $d->toArray(), $this->departments->all()),
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $department = $this->departments->find($id);
        abort_unless($department, 404, 'Department not found.');

        return response()->json(['data' => $department->toArray()]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $id = $this->departments->create($data);

        return response()->json(['data' => $this->departments->find($id)->toArray()], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        abort_unless($this->departments->find($id), 404, 'Department not found.');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $this->departments->update($id, $data);

        return response()->json(['data' => $this->departments->find($id)->toArray()]);
    }

    public function destroy(int $id): JsonResponse
    {
        abort_unless($this->departments->find($id), 404, 'Department not found.');

        $this->departments->delete($id);

        return response()->json(['message' => 'Department deleted.']);
    }
}
