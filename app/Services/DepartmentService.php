<?php

namespace App\Services;

use App\DTOs\DepartmentDTO;
use Illuminate\Support\Facades\DB;

class DepartmentService
{
    private string $table = 'departments';

    /** @return DepartmentDTO[] */
    public function all(): array
    {
        return DB::table($this->table)
            ->orderBy('name')
            ->get()
            ->map(fn ($row) => DepartmentDTO::fromRow($row))
            ->all();
    }

    public function find(int $id): ?DepartmentDTO
    {
        $row = DB::table($this->table)->find($id);

        return $row ? DepartmentDTO::fromRow($row) : null;
    }

    public function create(array $data): int
    {
        return DB::table($this->table)->insertGetId([
            'name' => $data['name'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function update(int $id, array $data): void
    {
        DB::table($this->table)->where('id', $id)->update([
            'name' => $data['name'],
            'updated_at' => now(),
        ]);
    }

    public function delete(int $id): void
    {
        DB::table($this->table)->delete($id);
    }
}
