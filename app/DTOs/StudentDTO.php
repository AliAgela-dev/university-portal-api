<?php

namespace App\DTOs;

class StudentDTO
{
    public function __construct(
        private ?int $id,
        private string $name,
        private string $email,
        private ?string $studentNumber = null,
        private ?int $departmentId = null,
        private ?string $departmentName = null,
    ) {}

    public static function fromRow(object $row): self
    {
        return new self(
            id: (int) $row->id,
            name: $row->name,
            email: $row->email,
            studentNumber: $row->student_number,
            departmentId: $row->department_id !== null ? (int) $row->department_id : null,
            departmentName: $row->department_name ?? null,
        );
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getStudentNumber(): ?string
    {
        return $this->studentNumber;
    }

    public function getDepartmentId(): ?int
    {
        return $this->departmentId;
    }

    public function getDepartmentName(): ?string
    {
        return $this->departmentName;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'student_number' => $this->studentNumber,
            'department' => $this->departmentId !== null
                ? ['id' => $this->departmentId, 'name' => $this->departmentName]
                : null,
        ];
    }
}
