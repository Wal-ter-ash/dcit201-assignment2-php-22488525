<?php
// Name: Walter Oliver Quarshie
// Student ID: 22488525
// Question 4: Abstraction

declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student ID' => '22488525', 'Name' => 'Walter Quarshie', 'Score' => 85],
    ['Student ID' => '10000001', 'Name' => 'Kwame Darlington', 'Score' => 72],
    ['Student ID' => '10000002', 'Name' => 'Prince Boateng', 'Score' => 64],
];

$exporters = [
    new CsvExporter('Lab Scores', '2026-12-27'),
    new MarkdownExporter('Lab Scores', '2026-12-27'),
];

foreach ($exporters as $exporter) {
    echo "--- {$exporter->getFileExtension()} export ---" . PHP_EOL;
    echo $exporter->export($rows);

    $path = saveReport($exporter, $rows, 'lab-scores');
    echo "Saved to output/" . basename($path) . PHP_EOL . PHP_EOL;
}

echo "--- Expected Failures ---" . PHP_EOL;

try {
    new ReportExporter('Lab Scores', '2026-12-27');
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}

try {
    $exporters[0]->export([]);
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}