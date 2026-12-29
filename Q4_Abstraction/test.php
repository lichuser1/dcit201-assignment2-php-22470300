<?php
declare(strict_types=1);
//STUDENT NAME: GASU DZIEDZOREM TETTEH
//STUDENT ID: 22470300
//Question 4
$labScores = [
    ['Student' => 'Yaw Boateng', 'Student ID' => '10934821', 'Score' => 85],
    ['Student' => 'Akua Darko', 'Student ID' => '10951204', 'Score' => 73],
    ['Student' => 'Kwesi Nyarko', 'Student ID' => '10967832', 'Score' => 64],
];

$today = date('Y-m-d');
$csvExporter = new CsvExporter('DCIT 201 Lab Scores', $today);
$markdownExporter = new MarkdownExporter('DCIT 201 Lab Scores', $today);

echo "--- CSV EXPORT ---\n";
echo $csvExporter->export($labScores) . "\n";

echo "--- MARKDOWN EXPORT ---\n";
echo $markdownExporter->export($labScores) . "\n";

echo 'Saved CSV: ' . saveReport($csvExporter, $labScores, 'lab_scores') . "\n";
echo 'Saved Markdown: ' . saveReport($markdownExporter, $labScores, 'lab_scores') . "\n";

// An abstract class cannot be instantiated. This is deliberately caught for the test.
try {
    // @phpstan-ignore-next-line Deliberate abstract-class instantiation test.
    new ReportExporter('Invalid report', $today);
} catch (Error $error) {
    echo 'Abstract ReportExporter instantiation rejected: ' . $error->getMessage() . "\n";
}