<?php

namespace App\Dto;

class InspectionDto
{
    public function __construct(
        public readonly string $description,
        public readonly string $type,
        public readonly string $inspectionDate,
        public readonly string $weekOfYear,
        public readonly string $status,
        public readonly string $recommendations,
        public readonly string $clientPhone​,
        public readonly string $createdAt
    ) {}
}