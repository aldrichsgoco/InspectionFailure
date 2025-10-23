<?php


namespace App\tests;

use App\Dto\JsonInputDto;
use App\Service\Classifier;
use App\Service\Processor;
use PHPUnit\Framework\TestCase;


final class ProcessorTest extends TestCase
{
    public function testMappingRules(): void
    {
        $JsonInputs = [
            JsonInputDto::fromArray([
            'number' => '1',
            'description' => 'Inspection scheduled for February. Please also take a look at the switchboard.',
            'dueDate' => '2025-02-10',
            'phone' => '123456789'
            ]),
            JsonInputDto::fromArray([
            'number' => '2',
            'description' => 'Meat slicer. The main blade does not work, very urgent.',
            'dueDate' => '2025-03-02',
            'phone' => '',
            ]),
            JsonInputDto::fromArray([
            'number' => '3',
            'description' => 'Meat slicer. The main blade does not work, very urgent.', // duplicate, should be skipped
            'dueDate' => '2025-03-02',
            'phone' => '999',
            ]),
            JsonInputDto::fromArray([
            'number' => '4',
            'description' => 'This is quite urgent because we have a chilled water leak near the ceiling in the corner. Please visit!'
            ]),
            JsonInputDto::fromArray([
            'number' => '5',
            'description' => '', // will go to failed
            ]),
        ];

        $processor = new Processor(new Classifier());
        $result = $processor->process($JsonInputs);

        $this->assertCount(1, $result['inspections']);
        $this->assertCount(2, $result['failureReports']);
        $this->assertCount(1, $result['failed']);

        $inspection = $result['inspections'][0];
        $this->assertSame('inspection', $inspection->type);
        $this->assertSame('scheduled', $inspection->status);
        $this->assertSame('2025-02-10', $inspection->inspectionDate);
        $this->assertSame('07', $inspection->weekOfYear);

        $fr1 = $result['failureReports'][0];
        $this->assertSame('critical', $fr1->priority);
        $this->assertSame('appointment', $fr1->status);
        $this->assertSame('2025-03-02', $fr1->serviceVisitDate);

        $fr2 = $result['failureReports'][1];
        $this->assertSame('high', $fr2->priority);
        $this->assertSame('new', $fr2->status);
        $this->assertSame('', $fr2->serviceVisitDate);
    }
}