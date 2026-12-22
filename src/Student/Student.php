<?php

declare(strict_types=1);

namespace App\Student;

class Student
{
    private string $firstName;
    private string $lastName;
    private array $grades = [];

    public function __construct(string $firstName, string $lastName)
    {
        $this->firstName = $firstName;
        $this->lastName = $lastName;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function addGrade(float $grade): void
    {
        $this->grades[] = $grade;
    }

    public function getGrades(): array
    {
        return $this->grades;
    }

    public function getAverage(): float
    {
        if (empty($this->grades)) {
            return 0.0;
        }
        return round(array_sum($this->grades) / count($this->grades), 2);
    }
}