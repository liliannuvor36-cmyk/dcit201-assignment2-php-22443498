<?php
// Name: Lilian Nuvor
// Student ID: 22443498
// Question 1: Encapsulation

declare(strict_types=1);

require_once 'StudentRecord.php';

$student = new StudentRecord("22443498", "Lilian Nuvor");

echo "Student ID: " . $student->studentId . PHP_EOL;
echo "Student Name: " . $student->getName() . PHP_EOL;

echo PHP_EOL . "--- Adding Scores ---" . PHP_EOL;

var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("DCIT 202", 76));
var_dump($student->addScore("DCIT 203", 92));

echo "Course count: " . $student->getCourseCount() . PHP_EOL;
echo "Average: " . $student->getAverage() . PHP_EOL;

echo PHP_EOL . "--- Grades ---" . PHP_EOL;

echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . PHP_EOL;
echo "DCIT 202 Grade: " . $student->getGrade("DCIT 202") . PHP_EOL;
echo "Missing Course: " . $student->getGrade("DCIT 204") . PHP_EOL;

echo PHP_EOL . "--- Invalid Scores ---" . PHP_EOL;

var_dump($student->addScore("DCIT 204", 105));
var_dump($student->addScore("DCIT 201", 80));
var_dump($student->addScore("DCIT201", 70));

echo PHP_EOL . "--- Name Validation ---" . PHP_EOL;

try {
    $student->setName("");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}

echo "Current name: " . $student->getName() . PHP_EOL;
echo PHP_EOL . "--- Encapsulation Tests ---" . PHP_EOL;

try {
    echo $student->scores;
} catch (Error $e) {
    echo "Private scores protected successfully." . PHP_EOL;
}

try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Readonly student ID protected successfully." . PHP_EOL;
}