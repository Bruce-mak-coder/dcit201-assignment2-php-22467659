<?php
// Name: JULIUS ASAMOAH DARKO | Student ID: 22467659 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

// Prints whether addScore() accepted or rejected the input
function tryAdd(StudentRecord $record, string $code, float $score): void
{
    $result = $record->addScore($code, $score) ? 'added' : 'rejected';
    echo "addScore('$code', $score): $result\n";
}

$record = new StudentRecord('10012345', '  Ama Mensah  ');
echo "Record: {$record->studentId}, {$record->getName()}\n";
echo "Average with no scores: {$record->getAverage()}\n\n";

echo "--- Valid scores ---\n";
tryAdd($record, 'DCIT 201', 85);
tryAdd($record, 'MATH 121', 76.5);
tryAdd($record, 'UGRC 110', 44);

echo "\n--- Invalid scores ---\n";
tryAdd($record, 'DCIT 203', 105);      // above 100
tryAdd($record, 'DCIT 205', -1);       // below 0
tryAdd($record, 'DCIT 201', 60);       // duplicate course
tryAdd($record, 'dcit201', 60);        // badly formatted code

echo "\n--- Results ---\n";
echo "Courses: {$record->getCourseCount()}\n";
echo "Score for DCIT 201: {$record->getScore('DCIT 201')}\n";
echo "Average: {$record->getAverage()}\n";

foreach (['DCIT 201', 'MATH 121', 'UGRC 110', 'STAT 111'] as $code) {
    echo "Grade for $code: {$record->getGrade($code)}\n";
}

echo "\n--- Protection ---\n";
$record->setName('  Ama Serwaa Mensah ');
echo "New name: {$record->getName()}\n";

try {
    new StudentRecord('1234', 'Kofi Boateng');
} catch (InvalidArgumentException $e) {
    echo "Bad ID: {$e->getMessage()}\n";
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}

try {
    $record->scores['DCIT 201'] = 100;
} catch (Error $e) {
    echo "Outside access: {$e->getMessage()}\n";
}

try {
    $record->studentId = '99999999';
} catch (Error $e) {
    echo "Change ID: {$e->getMessage()}\n";
}
