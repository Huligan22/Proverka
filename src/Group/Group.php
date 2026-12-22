<?php

declare(strict_types=1);

namespace App\Group;

use App\Student\Student;

class Group
{
    private string $groupName;
    private array $students = [];

    public function __construct(string $groupName)
    {
        $this->groupName = $groupName;
    }

    public function getGroupName(): string
    {
        return $this->groupName;
    }

    public function addStudent(Student $student): void
    {
        $this->students[] = $student;
    }

    public function getStudents(): array
    {
        return $this->students;
    }

    public function getGroupAverage(): float
    {
        if (empty($this->students)) {
            return 0.0;
        }

        $total = 0.0;
        foreach ($this->students as $student) {
            $total += $student->getAverage();
        }

        return round($total / count($this->students), 2);
    }

    public function getBestStudent(): ?Student
    {
        if (empty($this->students)) {
            return null;
        }

        $best = null;
        $maxAvg = -1;

        foreach ($this->students as $student) {
            $avg = $student->getAverage();
            if ($avg > $maxAvg) {
                $maxAvg = $avg;
                $best = $student;
            }
        }

        return $best;
    }
}