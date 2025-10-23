<?php


namespace App\Service;

class Classifier
{
    public function isInspection(string $description): bool
    {
        return (bool) preg_match('/\binspection\b/i', $description);
    }

    public function priorityFromDescription(string $description): string
    {
        if (preg_match('/\bvery\s+urgent\b/i', $description)) { return 'critical'; }
        if (preg_match('/(?<!very\s)\burgent\b/i', $description)) { return 'high'; }
        return 'normal';
    }
}