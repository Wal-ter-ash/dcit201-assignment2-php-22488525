<?php
// Name: Walter Oliver Quarshie
// Student ID: 22488525
// Question 1: Encapsulation

declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

// Shows whether a score was added or rejected
function tryAdd(StudentRecord $record, string $code, float $score): void
{
    $result = $record->addScore($code, $score) ? 'added' : 'rejected';
    echo "$code with score $score: $result" . PHP_EOL;
}

$record = new StudentRecord('22488525', '  Walter Oliver Quarshie  ');
echo "Student: {$record->getName()} ({$record->studentId})" . PHP_EOL;
echo "Average with no scores: {$record->getAverage()}" . PHP_EOL;

echo PHP_EOL . "--- Valid scores ---" . PHP_EOL;
tryAdd($record, 'DCIT 201', 85);
tryAdd($record, 'DCIT 203', 72.5);
tryAdd($record, 'MATH 223', 64);

echo PHP_EOL . "--- Invalid scores ---" . PHP_EOL;
tryAdd($record, 'DCIT 205', 105);  // above 100
tryAdd($record, 'DCIT 205', -5);   // below 0
tryAdd($record, 'DCIT 201', 90);   // duplicate course
tryAdd($record, 'dcit201', 70);    // badly formatted code

echo PHP_EOL . "--- Results ---" . PHP_EOL;
echo "Score for DCIT 201: {$record->getScore('DCIT 201')}" . PHP_EOL;
echo "Courses: {$record->getCourseCount()}" . PHP_EOL;
echo "Average: {$record->getAverage()}" . PHP_EOL;
foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 111'] as $code) {
    echo "Grade for $code: {$record->getGrade($code)}" . PHP_EOL;
}

echo PHP_EOL . "--- Expected Failures ---" . PHP_EOL;
try {
    new StudentRecord('123', 'Ama');
} catch (InvalidArgumentException $e) {
    echo "Bad ID: {$e->getMessage()}" . PHP_EOL;
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}" . PHP_EOL;
}

try {
    print_r($record->scores);
} catch (Error $e) {
    echo "Reading scores: {$e->getMessage()}" . PHP_EOL;
}

try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo "Changing ID: {$e->getMessage()}" . PHP_EOL;
}