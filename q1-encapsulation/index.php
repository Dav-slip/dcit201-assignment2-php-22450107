<?php

// Name: David Osei Effah | Student ID: 22450107 | Question 1

declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

// Turns true/false into a readable word.
function result(bool $added): string
{
    return $added ? 'accepted' : 'rejected';
}

$record = new StudentRecord('10987654', '  Ama Mensah  ');
echo "Student: {$record->getName()} ({$record->studentId})\n";
echo "Average with no scores: {$record->getAverage()}\n\n";

echo "Valid scores\n";
echo 'DCIT 201, 85: ' . result($record->addScore('DCIT 201', 85)) . "\n";
echo 'DCIT 203, 72.5: ' . result($record->addScore('DCIT 203', 72.5)) . "\n";
echo 'MATH 223, 44: ' . result($record->addScore('MATH 223', 44)) . "\n\n";

echo "Invalid scores\n";
echo 'DCIT 205, 105: ' . result($record->addScore('DCIT 205', 105)) . "\n";
echo 'DCIT 205, -1: ' . result($record->addScore('DCIT 205', -1)) . "\n";
echo 'DCIT 201 again: ' . result($record->addScore('DCIT 201', 60)) . "\n";
echo 'dcit201, 60: ' . result($record->addScore('dcit201', 60)) . "\n\n";

echo "Courses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";
echo "DCIT 201 score: {$record->getScore('DCIT 201')}\n";

foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'DCIT 205'] as $code) {
    echo "$code grade: {$record->getGrade($code)}\n";
}

echo "\nThings that should fail\n";

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}

try {
    new StudentRecord('123', 'Kofi Boateng');
} catch (InvalidArgumentException $e) {
    echo "Short ID: {$e->getMessage()}\n";
}

try {
    echo count($record->scores);
} catch (Error $e) {
    echo "Outside access: {$e->getMessage()}\n";
}

try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo "Change ID: {$e->getMessage()}\n";
}
