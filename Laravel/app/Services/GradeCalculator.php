<?php

namespace App\Services;

// Simple OOP example: one class with one job
class GradeCalculator
{
    public function grade(int $marks): string
    {
        return match (true) {
            $marks >= 90 => 'A+',
            $marks >= 80 => 'A',
            $marks >= 70 => 'B',
            $marks >= 60 => 'C',
            $marks >= 40 => 'D',
            default => 'F',
        };
    }
}
