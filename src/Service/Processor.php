<?php


namespace App\Service;

use App\Dto\FailureReportDto;
use App\Dto\InspectionDto;

class Processor
{
    public function __construct(private Classifier $classifier) {}

    /**
    * @param list<Message> $messages
    * @return array{inspections:list<Inspection>, failureReports:list<FailureReport>, failed:list<array<string,mixed>>}
    */
    public function process(array $messages): array
    {
    $seenDescriptions = [];
    $inspections = [];
    $failureReports = [];
    $failed = [];

    foreach ($messages as $i => $msg) {
        if (!$msg->description || !is_string($msg->description) || trim($msg->description) === '') {
            $failed[] = ['original' => $msg->original(), 'reason' => 'Missing description'];
            continue;
        }

        $descKey = mb_strtolower(trim($msg->description));
        if (isset($seenDescriptions[$descKey])) {
            continue;
        }

        $seenDescriptions[$descKey] = true;

        $isInspection = $this->classifier->isInspection($msg->description);
        if ($isInspection) {
            $due = DateHelper::parseYmd($msg->dueDate);
            $status = $due ? 'scheduled' : 'new';
            $inspectionDate = $due ? DateHelper::ymd($due) : '';
            $week = $due ? DateHelper::weekOfYear($due) : '';

            $inspections[] = new InspectionDto(
                $msg->description,
                'inspection',
                $inspectionDate,
                $week,
                $status,
                '',
                $msg->phone ?: '',
                '',
            );
            continue;
        }

        // Failure report
        $due = DateHelper::parseYmd($msg->dueDate);
        $status = $due ? 'appointment' : 'new';
        $priority = $this->classifier->priorityFromDescription($msg->description);

        $failureReports[] = new FailureReportDto(
            $msg->description,
            'failure_report',
            $priority,
            $due ? DateHelper::ymd($due) : '',
            $status,
            '',
            $msg->phone ?: '',
            '',
        );
    }

    return [
        'inspections' => $inspections,
        'failureReports' => $failureReports,
        'failed' => $failed,
    ];
    }
}