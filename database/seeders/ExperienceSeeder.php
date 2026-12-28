<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Experience;
use Illuminate\Support\Str;

class ExperienceSeeder extends Seeder
{
    public function run(): void
    {
        $experiences = [
            'Fresher',
            'Less than 1 Year',
            '1 - 2 Years',
            '2 - 3 Years',
            '3 - 5 Years',
            '5 - 7 Years',
            '7 - 10 Years',
            '10 - 15 Years',
            '15 - 20 Years',
            'More than 20 Years',
        ];

        foreach ($experiences as $experience) {
            Experience::updateOrCreate(
                ['slug' => Str::slug($experience)],
                [
                    'name' => $experience,
                    'is_active' => true,
                ]
            );
        }
    }
}