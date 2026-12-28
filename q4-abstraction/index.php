<?php
declare(strict_types=1);

// Name: Yasmin Jaafar
// StudentID: 22433093
// Question 4: Abstraction


require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student' => 'Ama Mensah', 'Course' => 'DCIT 201', 'Score' => 85],
    ['Student' => 'Kojo Asare', 'Course' => 'DCIT 201', 'Score' => 72],
    ['Student' => 'Abena Owusu', 'Course' => 'DCIT 201', 'Score' => 94],
];

$date = date('Y-m-d');

$csvExporter = new CsvExporter('Lab Scores', $date);
$markdownExporter = new MarkdownExporter('Lab Scores', $date);

$csvOutput = $csvExporter->export($rows);
$markdownOutput = $markdownExporter->export($rows);

echo '<pre>';

echo "CSV export:\n";
echo htmlspecialchars($csvOutput, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
echo "\n\nMarkdown export:\n";
echo htmlspecialchars($markdownOutput, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

$csvPath = saveReport($csvExporter, $rows, 'lab_scores');
$markdownPath = saveReport($markdownExporter, $rows, 'lab_scores');

echo "\n\nSaved files:\n";
echo htmlspecialchars($csvPath, ENT_QUOTES, 'UTF-8') . "\n";
echo htmlspecialchars($markdownPath, ENT_QUOTES, 'UTF-8') . "\n";

echo "\nAbstract class instantiation check:\n";
try {
    $report = new ReportExporter('Lab Scores', $date);
} catch (Error $e) {
    echo "Rejected: ReportExporter is abstract and cannot be instantiated.\n";
}

echo '</pre>';