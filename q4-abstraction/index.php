<?php
declare(strict_types=1);

// Name: Lilian Nuvor
// Student ID: 22443498
// Question 4 - Abstraction

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(
    Exportable $exporter,
    array $rows,
    string $basename
): string {
    if (!is_dir('output')) {
        mkdir('output', 0777, true);
    }

    $filename = 'output/' . $basename . '.'
        . $exporter->getFileExtension();

    file_put_contents($filename, $exporter->export($rows));

    return $filename;
}

$rows = [
    [
        "Student ID" => "22443498",
        "Name" => "Lilian Nuvor",
        "Score" => 85
    ],
    [
        "Student ID" => "22443499",
        "Name" => "Ama Mensah",
        "Score" => 78
    ],
    [
        "Student ID" => "22443500",
        "Name" => "John Smith",
        "Score" => 92
    ]
];

$date = date("Y-m-d");

$csvExporter = new CsvExporter("Student Report", $date);
$markdownExporter = new MarkdownExporter("Student Report", $date);

echo "===== CSV REPORT =====\n";
echo $csvExporter->export($rows) . "\n\n";

echo "===== MARKDOWN REPORT =====\n";
echo $markdownExporter->export($rows) . "\n\n";

echo "===== SAVING REPORTS =====\n";

echo "CSV saved to: "
    . saveReport($csvExporter, $rows, "student-report") . "\n";

echo "Markdown saved to: "
    . saveReport($markdownExporter, $rows, "student-report") . "\n";

echo "\n===== ABSTRACTION TEST =====\n";

try {
    $report = new ReportExporter("Test", $date);
} catch (Error $error) {
    echo "Abstract class cannot be instantiated directly.\n";
}