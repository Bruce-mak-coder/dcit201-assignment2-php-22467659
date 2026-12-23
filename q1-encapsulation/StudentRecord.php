<?php
// Name: JULIUS ASAMOAH DARKO | Student ID: 22467659 | Question 1
declare(strict_types=1);

class StudentRecord
{
    // Course code => score, for example 'DCIT 201' => 78.5
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        // D stops $ from matching before a trailing newline
        if (!preg_match('/^\d{8}$/D', $studentId)) {
            throw new InvalidArgumentException('Student ID must be exactly 8 digits.');
        }

        // Reuse the setter so the name is trimmed and checked here too
        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }

        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} \d{3}$/D', $courseCode)) {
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

    // null means the course has not been added
    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if ($this->scores === []) {
            return 0.0;
        }

        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);

        if ($score === null) {
            return 'N/A';
        }

        // Arms are checked from top to bottom; the first true one wins
        return match (true) {
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default => 'F',
        };
    }
}
