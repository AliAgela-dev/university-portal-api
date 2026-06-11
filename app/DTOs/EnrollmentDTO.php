<?php

namespace App\DTOs;

class EnrollmentDTO
{
    public function __construct(
        private ?int $id,
        private int $studentId,
        private int $courseId,
        private ?string $grade = null,
        private ?string $studentName = null,
        private ?string $courseTitle = null,
        private ?string $courseCode = null,
    ) {}

    public static function fromRow(object $row): self
    {
        return new self(
            id: (int) $row->id,
            studentId: (int) $row->student_id,
            courseId: (int) $row->course_id,
            grade: $row->grade,
            studentName: $row->student_name ?? null,
            courseTitle: $row->course_title ?? null,
            courseCode: $row->course_code ?? null,
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStudentId(): int
    {
        return $this->studentId;
    }

    public function getCourseId(): int
    {
        return $this->courseId;
    }

    public function getGrade(): ?string
    {
        return $this->grade;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'grade' => $this->grade,
            'student' => [
                'id' => $this->studentId,
                'name' => $this->studentName,
            ],
            'course' => [
                'id' => $this->courseId,
                'title' => $this->courseTitle,
                'course_code' => $this->courseCode,
            ],
        ];
    }
}
