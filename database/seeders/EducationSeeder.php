<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Education;
use Illuminate\Support\Str;

class EducationSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            'No Formal Education',
            'High School',
            'Secondary School',
            'Certificate',
            'Diploma',
            'Associate Degree',
            'Bachelor Degree',
            'Graduate Certificate',
            'Graduate Diploma',
            'Master Degree',
            'Doctorate / PhD',
            'Professional Degree',
            'Apprenticeship',
            'Trade Qualification',
        ];

        foreach ($levels as $level) {
            Education::updateOrCreate(
                ['slug' => Str::slug($level)],
                [
                    'name' => $level,
                    'is_active' => true,
                ]
            );
        }
    }
}