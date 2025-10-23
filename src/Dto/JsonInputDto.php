<?php

namespace App\Dto;

class JsonInputDto
{
    public function __construct(
        public readonly string $number,
        public readonly string $description,
        public readonly string $dueDate,
        public readonly string $phone
    ) {}

    /** @param array<string,mixed> $row */
    public static function fromArray(array $row): self
    {
    return new self(
        number: isset($row['number']) && is_string($row['number']) ? trim($row['number']) : '',
        description: isset($row['description']) && is_string($row['description']) ? trim($row['description']) : '',
        dueDate: isset($row['dueDate']) && is_string($row['dueDate']) ? trim($row['dueDate']) : '',
        phone: isset($row['phone']) && is_string($row['phone']) ? trim($row['phone']) : ''
        );
    }


    /** @return array<string,mixed> */
    public function original(): array
    {
        return [
        'number' => $this->number,
        'description' => $this->description,
        'dueDate' => $this->dueDate,
        'phone' => $this->phone
        ];
    }
}