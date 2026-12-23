<?php
declare(strict_types=1);

// Name: Emmanuel Frimpong | Student ID: 22474129 | Question 1

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (strlen($studentId) !== 8 || !ctype_digit($studentId)) {
            throw new InvalidArgumentException("Student ID must be exactly 8 digits.");
        }
        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $cleanName = trim($name);
        if ($cleanName === '') {
            throw new InvalidArgumentException("Name cannot be empty.");
        }
        $this->name = $cleanName;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!$this->isValidCourseCode($courseCode)) {
            return false;
        }
        if ($score < 0 || $score > 100) {
            return false;
        }
        if (isset($this->scores[$courseCode])) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    private function isValidCourseCode(string $code): bool
    {
        if (strlen($code) !== 8) {
            return false;
        }

        $letters = substr($code, 0, 4);
        $space = substr($code, 4, 1);
        $digits = substr($code, 5, 3);

        if (!ctype_upper($letters)) {
            return false;
        }
        if ($space !== ' ') {
            return false;
        }
        if (!ctype_digit($digits)) {
            return false;
        }

        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        if (isset($this->scores[$courseCode])) {
            return $this->scores[$courseCode];
        }
        return null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        $count = count($this->scores);
        if ($count === 0) {
            return 0.0;
        }

        $sum = 0.0;
        foreach ($this->scores as $score) {
            $sum = $sum + $score;
        }

        $average = $sum / $count;
        return round($average, 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!isset($this->scores[$courseCode])) {
            return "N/A";
        }

        $score = (int) round($this->scores[$courseCode]);

        return match (true) {
            $score >= 80 && $score <= 100 => 'A',
            $score >= 75 && $score <= 79  => 'B+',
            $score >= 70 && $score <= 74  => 'B',
            $score >= 65 && $score <= 69  => 'C+',
            $score >= 60 && $score <= 64  => 'C',
            $score >= 55 && $score <= 59  => 'D+',
            $score >= 50 && $score <= 54  => 'D',
            $score >= 45 && $score <= 49  => 'E',
            default                       => 'F',
        };
    }
}
