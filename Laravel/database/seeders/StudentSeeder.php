<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        // Made-up sample data
        $rows = [
            ['CSE-001', 'Sample Student One', 'one@example.com', 'CSE', 3, 91],
            ['CSE-002', 'Sample Student Two', 'two@example.com', 'CSE', 3, 76],
            ['ECE-001', 'Sample Student Three', 'three@example.com', 'ECE', 3, 64],
            ['ME-001', 'Sample Student Four', 'four@example.com', 'ME', 3, 38],
        ];

        foreach ($rows as [$roll, $name, $email, $branch, $sem, $marks]) {
            Student::updateOrCreate(['roll_no' => $roll], [
                'name' => $name, 'email' => $email, 'branch' => $branch,
                'semester' => $sem, 'marks' => $marks,
            ]);
        }
    }
}
