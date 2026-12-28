<?php
declare(strict_types=1);
//STUDENT NAME: GASU DZIEDZOREM TETTEH
//STUDENT ID: 22470300
//Question 1
$student = new StudentRecord('12345678', ' Ama Mensah ');
echo "Student: {$student->getName()} ({$student->studentId})\n";
echo 'DCIT 201 added: ' . ($student->addScore('DCIT 201', 82.5) ? 'yes' : 'no') . "\n";
echo 'DCIT 205 added: ' . ($student->addScore('DCIT 205', 74.0) ? 'yes' : 'no') . "\n";
echo 'Score above 100 rejected: ' . (!$student->addScore('DCIT 206', 105.0) ? 'yes' : 'no') . "\n";
echo 'Duplicate course rejected: ' . (!$student->addScore('DCIT 201', 90.0) ? 'yes' : 'no') . "\n";
echo 'Bad course code rejected: ' . (!$student->addScore('dcit201', 60.0) ? 'yes' : 'no') . "\n";
echo 'Average: ' . number_format($student->getAverage(), 2) . "\n";
echo 'DCIT 201 grade: ' . $student->getGrade('DCIT 201') . "\n";
echo 'DCIT 205 grade: ' . $student->getGrade('DCIT 205') . "\n";
echo 'Missing course grade: ' . $student->getGrade('DCIT 299') . "\n";

try {
    $student->setName('   ');
} catch (InvalidArgumentException $error) {
    echo 'Empty name rejected: ' . $error->getMessage() . "\n";
}

try {
    /** @phpstan-ignore-next-line Deliberate test of private-property protection. */
    var_dump($student->scores);
} catch (Error $error) {
    echo 'Private scores access rejected: ' . $error->getMessage() . "\n";
}

try {
    /** @phpstan-ignore-next-line Deliberate test of readonly-property protection. */
    $student->studentId = '87654321';
} catch (Error $error) {
    echo 'Readonly student ID change rejected: ' . $error->getMessage() . "\n";
}