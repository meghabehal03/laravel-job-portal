<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Industry;
use Illuminate\Support\Str;

class IndustrySeeder extends Seeder
{
    public function run(): void
    {
        $industries = [
            'Information Technology',
            'Healthcare',
            'Construction',
            'Education',
            'Finance and Banking',
            'Manufacturing',
            'Retail',
            'Hospitality and Tourism',
            'Transportation and Logistics',
            'Agriculture',
            'Mining',
            'Energy and Utilities',
            'Government',
            'Telecommunications',
            'Real Estate',
            'Professional Services',
            'Automotive',
            'Food and Beverage',
            'Media and Entertainment',
            'Human Resources',
            'Aerospace',
            'Environmental Services',
            'Social Services',
            'Legal Services',
            'Insurance',
        ];

        foreach ($industries as $name) {
            Industry::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'is_active' => true,
                ]
            );
        }
    }
}