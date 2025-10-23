<?php

namespace App\Dto;

class FailureReportDto
{
    public function __construct(
        public readonly string $description,
        public readonly string $type,
        public readonly string $priority,
        public readonly string $serviceVisitDate,
        public readonly string $status,
        public readonly string $serviceNotes,
        public readonly string $clientPhone​,
        public readonly string $createdAt
    ) {}
}