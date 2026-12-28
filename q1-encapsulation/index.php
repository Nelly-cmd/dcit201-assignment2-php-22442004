<?php
// Name: Nelson Amoako Yeboah | Student ID: 22442004 | Question: Q1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22442004', 'Nelson Amoako Yeboah');
echo "Student: {$record->getName()} (ID: {$record->studentId})\n\n";

// Valid scores
echo "Add DCIT 201 (84.5): " . ($record->addScore('DCIT 201', 84.5) ? 'true' : 'false') . "\n";
echo "Add DCIT 203 (76): " . ($record->addScore('DCIT 203', 76) ? 'true' : 'false') . "\n";
echo "Add MATH 223 (68): " . ($record->addScore('MATH 223', 68) ? 'true' : 'false') . "\n";

// Invalid scores / course codes
echo "Add score above 100 (105): " . ($record->addScore('DCIT 205', 105) ? 'true' : 'false') . "\n";
echo "Add duplicate DCIT 201: " . ($record->addScore('DCIT 201', 90) ? 'true' : 'false') . "\n";
echo "Add badly formatted code (dcit201): " . ($record->addScore('dcit201', 70) ? 'true' : 'false') . "\n\n";

// Summary & grades
echo "Course count: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";
echo "Grade DCIT 201: {$record->getGrade('DCIT 201')}\n";
echo "Grade DCIT 203: {$record->getGrade('DCIT 203')}\n";
echo "Grade MATH 223: {$record->getGrade('MATH 223')}\n";
echo "Grade DCIT 999 (not added): {$record->getGrade('DCIT 999')}\n\n";

// Try/catch demonstrations
try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Caught empty name: {$e->getMessage()}\n";
}

try {
    $s = $record->scores;
} catch (Error $e) {
    echo "Caught direct \$scores access: {$e->getMessage()}\n";
}

try {
    $record->studentId = '99999999';
} catch (Error $e) {
    echo "Caught \$studentId modification: {$e->getMessage()}\n";
}