<?php

namespace App\Command;

use App\Dto\JsonInputDto;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use App\Service\Classifier;
use App\Service\JsonWriter;
use App\Service\Processor;

#[AsCommand(
    name: 'app:process',
    description: 'Add a short description for your command',
)]
class ProcessCommand extends Command
{
    public function __construct()
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('input', InputArgument::REQUIRED, 'Path to the input JSON file')
            ->addOption('out-dir', null, InputOption::VALUE_REQUIRED, 'Output directory path', './out');
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $source = (string)$input->getArgument('input');
        $outDir = (string)$input->getOption('out-dir');

        $output->writeln("<info>Reading source:</info> {$source}");
        if (!is_file($source)) {
            $output->writeln("<error>Source file not found</error>");
            return Command::FAILURE;
        }

        $raw = file_get_contents($source);
        if ($raw === false) {
            $output->writeln('<error>Could not read source file</error>');
            return Command::FAILURE;
        }

        $data = json_decode($raw, true);
        if (!is_array($data)) {
            $output->writeln('<error>Invalid JSON (expected an array)</error>');
            return Command::FAILURE;
        }

        $JsonInput = [];
        foreach ($data as $row) {
            if (!is_array($row)) {
                $JsonInput[] = JsonInputDto::fromArray(['description' => null]);
                continue;
            }
            $JsonInput[] = JsonInputDto::fromArray($row);
        }

        $processor = new Processor(new Classifier());
        $result = $processor->process($JsonInput);

        $writer = new JsonWriter();
        $inspectionsOut = rtrim($outDir, '/').'/inspections.json';
        $failureOut = rtrim($outDir, '/').'/failure_reports.json';
        $failedOut = rtrim($outDir, '/').'/failed_messages.json';

        // Transform entities to arrays
        $inspectionsRows = $result['inspections'];
        $failureRows = $result['failureReports'];
        $failedRows = $result['failed'];


        $writer->write($inspectionsOut, $inspectionsRows);
        $writer->write($failureOut, $failureRows);
        $writer->write($failedOut, $failedRows);


        // Summary
        $totalProcessed = count($JsonInput);
        $numInspections = count($inspectionsRows);
        $numFailures = count($failureRows);
        $numFailed = count($failedRows);


        $output->writeln('');
        $output->writeln('<comment>Summary</comment>');
        $output->writeln("Total messages: {$totalProcessed}");
        $output->writeln("Inspections created: {$numInspections}");
        $output->writeln("Failure reports created: {$numFailures}");
        $output->writeln("Not processed: {$numFailed}");


        if ($numFailed > 0) {
        $output->writeln('<info>Some messages could not be processed; see failed_messages.json</info>');
        }

        return Command::SUCCESS;
    }

}
