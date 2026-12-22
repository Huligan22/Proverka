<?php

declare(strict_types=1);

use App\Student\Student;
use App\Group\Group;

function printStudentInfo(Student $student): void
{
    echo "Студент: {$student->getFirstName()} {$student->getLastName()} | Средний балл: {$student->getAverage()}" . PHP_EOL;
}

function printGroupInfo(Group $group): void
{
    echo "Группа: {$group->getGroupName()} | Студентов: " . count($group->getStudents()) . " | Общий средний балл: {$group->getGroupAverage()}" . PHP_EOL;
}