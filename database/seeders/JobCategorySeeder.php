<?php

namespace Database\Seeders;

use App\Models\JobCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class JobCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Administration',
            'Accounting & Finance',
            'Agriculture',
            'Construction',
            'Customer Service',
            'Education',
            'Engineering',
            'Food Services',
            'Government',
            'Healthcare',
            'Hospitality',
            'Human Resources',
            'Information Technology',
            'Logistics & Transportation',
            'Manufacturing',
            'Marketing',
            'Retail',
            'Sales',
            'Social Services',
            'Trades',
        ];

        foreach ($categories as $index => $category) {
            JobCategory::updateOrCreate(
                ['slug' => Str::slug($category)],
                [
                    'name' => $category,
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
