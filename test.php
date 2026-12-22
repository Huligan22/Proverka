<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\Student\Student;
use App\Group\Group;

$student1 = new Student('Иван', 'Петров');
$student1->addGrade(85);
$student1->addGrade(90);
$student1->addGrade(78);

$student2 = new Student('Мария', 'Сидорова');
$student2->addGrade(95);
$student2->addGrade(92);
$student2->addGrade(88);

$student3 = new Student('Алексей', 'Козлов');
$student3->addGrade(70);
$student3->addGrade(65);
$student3->addGrade(75);

$group = new Group('ИС-201');
$group->addStudent($student1);
$group->addStudent($student2);
$group->addStudent($student3);

echo "=== Информация о студентах ===" . PHP_EOL;
foreach ($group->getStudents() as $student) {
    printStudentInfo($student);
}

echo PHP_EOL . "=== Информация о группе ===" . PHP_EOL;
printGroupInfo($group);

$best = $group->getBestStudent();
if ($best) {
    echo PHP_EOL . "Лучший студент: {$best->getFirstName()} {$best->getLastName()} ({$best->getAverage()})" . PHP_EOL;
}