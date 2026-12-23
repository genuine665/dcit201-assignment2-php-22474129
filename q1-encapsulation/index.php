<?php
declare(strict_types=1);

// Name: Emmanuel Frimpong | Student ID: 22474129 | Question 1

require_once 'StudentRecord.php';

$record = new StudentRecord("22474129", "  Emmanuel Frimpong  ");
echo "Student: " . $record->getName() . " (ID: " . $record->studentId . ")\n";
echo "Initial Average: " . $record->getAverage() . "\n\n";

$added1 = $record->addScore("DCIT 201", 85.0);
echo "Add DCIT 201 (85): " . ($added1 ? "true" : "false") . "\n";

$added2 = $record->addScore("DCIT 203", 72.0);
echo "Add DCIT 203 (72): " . ($added2 ? "true" : "false") . "\n";

$added3 = $record->addScore("MATH 223", 58.0);
echo "Add MATH 223 (58): " . ($added3 ? "true" : "false") . "\n";

$over100 = $record->addScore("DCIT 205", 105.0);
echo "Add Score > 100 (105): " . ($over100 ? "true" : "false") . "\n";

$duplicate = $record->addScore("DCIT 201", 90.0);
echo "Add Duplicate (DCIT 201): " . ($duplicate ? "true" : "false") . "\n";

$badCode = $record->addScore("dcit201", 75.0);
echo "Add Bad Code (dcit201): " . ($badCode ? "true" : "false") . "\n\n";

echo "Course Count: " . $record->getCourseCount() . "\n";
echo "Average Score: " . $record->getAverage() . "\n";
echo "Grade DCIT 201: " . $record->getGrade("DCIT 201") . "\n";
echo "Grade DCIT 203: " . $record->getGrade("DCIT 203") . "\n";
echo "Grade MATH 223: " . $record->getGrade("MATH 223") . "\n";
echo "Grade STAT 221 (Not Added): " . $record->getGrade("STAT 221") . "\n\n";

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Caught empty name error: " . $e->getMessage() . "\n";
}

try {
    $scores = $record->scores;
} catch (Error $e) {
    echo "Caught private property access: " . $e->getMessage() . "\n";
}

try {
    $record->studentId = "99999999";
} catch (Error $e) {
    echo "Caught readonly modification: " . $e->getMessage() . "\n";
}
