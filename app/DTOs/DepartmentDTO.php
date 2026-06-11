<?php

namespace App\DTOs;

/**
 * Department Data Transfer Object.
 *
 * Holds one department's data in private properties (encapsulation) and can
 * serialise itself to an array for the JSON API via toArray().
 */
class DepartmentDTO
{
    public function __construct(
        private ?int $id,
        private string $name,
    ) {}

    public static function fromRow(object $row): self
    {
        return new self(
            id: (int) $row->id,
            name: $row->name,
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

    /** The JSON shape returned by the API. */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
        ];
    }
}
