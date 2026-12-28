<?php
declare(strict_types=1);

// Name: Yasmin Jaafar
// StudentID: 22433093
// Question 1: Encapsulation

require_once __DIR__ . '/StudentRecord.php';
 
echo '<pre>';

$record = new StudentRecord('12345678', 'Yasmin Jaafar');

echo "Adding valid scores:\n";
echo 'DCIT 201 (85.5): ' . var_export($record->addScore('DCIT 201', 85.5), true) . "\n";
echo 'DCIT 202 (77): ' . var_export($record->addScore('DCIT 202', 77), true) . "\n";
echo 'DCIT 301 (92): ' . var_export($record->addScore('DCIT 301', 92), true) . "\n";

echo "\nRejected scores:\n";
echo 'Above 100: ' . var_export($record->addScore('DCIT 303', 105), true) . "\n";
echo 'Duplicate course: ' . var_export($record->addScore('DCIT 201', 90), true) . "\n";
echo 'Bad course code: ' . var_export($record->addScore('dcit 204', 80), true) . "\n";

echo "\nAverage: {$record->getAverage()}\n";

echo "\nGrades:\n";
echo 'DCIT 201: ' . $record->getGrade('DCIT 201') . "\n";
echo 'DCIT 202: ' . $record->getGrade('DCIT 202') . "\n";
echo 'DCIT 301: ' . $record->getGrade('DCIT 301') . "\n";
echo 'DCIT 999: ' . $record->getGrade('DCIT 999') . "\n";

echo "\nChecking empty name:\n";
try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Rejected: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "\n";
}

echo "\nChecking private scores access:\n";
try {
    $record->scores;
} catch (Error $e) {
    echo "Rejected: \$scores cannot be accessed from outside the class.\n";
}

echo "\nChecking readonly student ID:\n";
try {
    $record->studentId = '87654321';
} catch (Error $e) {
    echo "Rejected: \$studentId cannot be changed after creation.\n"; 
}

echo '</pre>';