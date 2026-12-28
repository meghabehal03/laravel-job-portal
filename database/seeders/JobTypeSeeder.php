<?php

namespace Database\Seeders;

use App\Models\JobType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class JobTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            'Full Time',
            'Part Time',
            'Permanent',
            'Contract',
            'Temporary',
            'Casual',
            'Internship',
            'Seasonal',
            'Freelance',
            'Volunteer',
            'Apprenticeship',
            'Co-op',
        ];

        foreach ($types as $type) {
            JobType::updateOrCreate(
                ['slug' => Str::slug($type)],
                [
                    'name' => $type,
                    'is_active' => true,
                ]
            );
        }
    }
}
