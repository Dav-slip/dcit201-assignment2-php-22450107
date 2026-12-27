<?php

// Name: David Osei Effah | Student ID: 22450107 | Question 4

declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

// Make sure the output folder is created inside this question's folder.
chdir(__DIR__);

$rows = [
    ['Student ID' => '10987654', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['Student ID' => '10987655', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['Student ID' => '10987656', 'Name' => 'Efua Owusu', 'Score' => 64],
];

$exporters = [
    new CsvExporter('Lab Scores', '2026-12-27'),
    new MarkdownExporter('Lab Scores', '2026-12-27'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

try {
    new ReportExporter('Lab Scores', '2026-12-27');
} catch (Error $e) {
    echo "Rejected: {$e->getMessage()}\n";
}
