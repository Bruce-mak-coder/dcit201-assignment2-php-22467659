<?php
// Name: JULIUS ASAMOAH DARKO | Student ID: 22467659 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

// Make "output" mean the folder inside q4, wherever the script is run from
chdir(__DIR__);

$rows = [
    ['Student ID' => '10012345', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['Student ID' => '10012346', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['Student ID' => '10012347', 'Name' => 'Owusu, Yaw', 'Score' => 64],
];

$exporters = [
    new CsvExporter('DCIT 201 Lab Scores', '2026-12-24'),
    new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-24'),
];

foreach ($exporters as $exporter) {
    echo "--- {$exporter->getFileExtension()} ---\n";
    echo $exporter->export($rows);
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

echo "--- Cases that should fail ---\n";

try {
    new ReportExporter('Test', '2026-12-24');
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}

try {
    $exporters[0]->export([]);
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}
