<?php

namespace App\Services;

use App\DTOs\EnrollmentDTO;
use Illuminate\Support\Facades\DB;

class EnrollmentService
{
    private string $table = 'enrollments';

    /** @return EnrollmentDTO[] */
    public function all(): array
    {
        return $this->baseQuery()
            ->orderByDesc('enrollments.id')
            ->get()
            ->map(fn ($row) => EnrollmentDTO::fromRow($row))
            ->all();
    }

    public function find(int $id): ?EnrollmentDTO
    {
        $row = $this->baseQuery()->where('enrollments.id', $id)->first();

        return $row ? EnrollmentDTO::fromRow($row) : null;
    }

    public function create(array $data): int
    {
        return DB::table($this->table)->insertGetId([
            'student_id' => $data['student_id'],
            'course_id' => $data['course_id'],
            'grade' => $data['grade'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function update(int $id, array $data): void
    {
        DB::table($this->table)->where('id', $id)->update([
            'student_id' => $data['student_id'],
            'course_id' => $data['course_id'],
            'grade' => $data['grade'] ?? null,
            'updated_at' => now(),
        ]);
    }

    public function delete(int $id): void
    {
        DB::table($this->table)->delete($id);
    }

    private function baseQuery()
    {
        return DB::table('enrollments')
            ->join('students', 'enrollments.student_id', '=', 'students.id')
            ->join('courses', 'enrollments.course_id', '=', 'courses.id')
            ->select(
                'enrollments.*',
                'students.name as student_name',
                'courses.title as course_title',
                'courses.course_code as course_code',
            );
    }
}
