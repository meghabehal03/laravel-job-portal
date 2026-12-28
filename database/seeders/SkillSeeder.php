<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Skill;
use Illuminate\Support\Str;

class SkillSeeder extends Seeder
{
    public function run(): void
    {
        $skills = [
            'Communication',
            'Customer Service',
            'Leadership',
            'Teamwork',
            'Problem Solving',
            'Time Management',
            'Microsoft Excel',
            'Microsoft Word',
            'Data Entry',
            'Project Management',
            'Sales',
            'Marketing',
            'Accounting',
            'Bookkeeping',
            'Human Resources',
            'PHP',
            'Laravel',
            'JavaScript',
            'HTML',
            'CSS',
            'React',
            'Node.js',
            'MySQL',
            'Python',
            'Graphic Design',
            'Digital Marketing',
            'Social Media Management',
            'Construction',
            'Welding',
            'Electrical',
            'Plumbing',
            'Driving',
            'Forklift Operation',
            'Food Preparation',
            'First Aid',
            'Health and Safety',
        ];

        foreach ($skills as $name) {
            Skill::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'is_active' => true,
                ]
            );
        }
    }
}