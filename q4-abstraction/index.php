<?php
// Name: Nelson Amoako Yeboah | Student ID: 22442004 | Question: Q4
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = __DIR__ . '/output';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $path = $dir . '/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));

    return $path;
}

$rows = [
    ['StudentID' => '22442001', 'Name' => 'Ama Mensah', 'Score' => 84],
    ['StudentID' => '22442002', 'Name' => 'Kwame Boateng', 'Score' => 76],
    ['StudentID' => '22442004', 'Name' => 'Nelson Yeboah', 'Score' => 91],
];

$csv = new CsvExporter('DCIT 201 Lab Scores', '2026-12-28');
$md  = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-28');

echo "--- CSV Export ---\n";
echo $csv->export($rows) . "\n\n";

echo "--- Markdown Export ---\n";
echo $md->export($rows) . "\n\n";

$csvPath = saveReport($csv, $rows, 'lab_scores');
$mdPath  = saveReport($md, $rows, 'lab_scores');

echo "Saved CSV to: {$csvPath}\n";
echo "Saved Markdown to: {$mdPath}\n\n";

// Attempt to instantiate abstract class ReportExporter
try {
    $exporter = new ReportExporter('Test', '2026-12-28');
} catch (Error $e) {
    echo "Caught abstract instantiation error: {$e->getMessage()}\n";
}