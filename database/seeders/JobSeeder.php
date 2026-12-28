<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Job;
use App\Models\Company;
use App\Models\JobCategory;
use Illuminate\Support\Str;
use Carbon\Carbon;

class JobSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::first();

        if (!$company) {
            $this->command->warn('Please create a company before running JobSeeder.');
            return;
        }

        $category = JobCategory::where('is_active', true)->first();

        if (!$category) {
            $this->command->warn('Please create job categories before running JobSeeder.');
            return;
        }

        $jobs = [
            [
                'job_title' => 'PHP Laravel Developer',
                'city' => 'Toronto',
                'province' => 'Ontario',
                'salary' => 75000,
                'job_type' => 'full_time',
                'min_experience' => '2 Years',
                'min_education' => 'Bachelor Degree',
                'job_description' => 'Develop and maintain web applications using PHP and Laravel.',
            ],
            [
                'job_title' => 'Frontend Developer',
                'city' => 'Vancouver',
                'province' => 'British Columbia',
                'salary' => 65000,
                'job_type' => 'full_time',
                'min_experience' => '1 Year',
                'min_education' => 'Diploma',
                'job_description' => 'Build responsive and user-friendly web interfaces.',
            ],
            [
                'job_title' => 'Customer Service Representative',
                'city' => 'Calgary',
                'province' => 'Alberta',
                'salary' => 42000,
                'job_type' => 'full_time',
                'min_experience' => 'Fresher',
                'min_education' => 'High School',
                'job_description' => 'Handle customer inquiries and provide support.',
            ],
            [
                'job_title' => 'Accountant',
                'city' => 'Winnipeg',
                'province' => 'Manitoba',
                'salary' => 58000,
                'job_type' => 'full_time',
                'min_experience' => '2 Years',
                'min_education' => 'Bachelor Degree',
                'job_description' => 'Manage financial records and prepare reports.',
            ],
            [
                'job_title' => 'Registered Nurse',
                'city' => 'Ottawa',
                'province' => 'Ontario',
                'salary' => 85000,
                'job_type' => 'full_time',
                'min_experience' => '2 Years',
                'min_education' => 'Bachelor Degree',
                'job_description' => 'Provide patient care and support healthcare teams.',
            ],
            [
                'job_title' => 'Construction Labourer',
                'city' => 'Edmonton',
                'province' => 'Alberta',
                'salary' => 45000,
                'job_type' => 'full_time',
                'min_experience' => 'Fresher',
                'min_education' => 'High School',
                'job_description' => 'Assist construction teams with daily site activities.',
            ],
            [
                'job_title' => 'Digital Marketing Specialist',
                'city' => 'Montreal',
                'province' => 'Quebec',
                'salary' => 60000,
                'job_type' => 'contract',
                'min_experience' => '2 Years',
                'min_education' => 'Diploma',
                'job_description' => 'Manage digital campaigns, SEO and social media.',
            ],
            [
                'job_title' => 'Warehouse Associate',
                'city' => 'Mississauga',
                'province' => 'Ontario',
                'salary' => 40000,
                'job_type' => 'part_time',
                'min_experience' => 'Fresher',
                'min_education' => 'High School',
                'job_description' => 'Handle inventory, packing and warehouse operations.',
            ],
            [
                'job_title' => 'Electrician',
                'city' => 'Halifax',
                'province' => 'Nova Scotia',
                'salary' => 62000,
                'job_type' => 'full_time',
                'min_experience' => '3 Years',
                'min_education' => 'Trade Qualification',
                'job_description' => 'Install, maintain and repair electrical systems.',
            ],
            [
                'job_title' => 'Administrative Assistant',
                'city' => 'Saskatoon',
                'province' => 'Saskatchewan',
                'salary' => 43000,
                'job_type' => 'full_time',
                'min_experience' => '1 Year',
                'min_education' => 'Diploma',
                'job_description' => 'Provide administrative and office support.',
            ],
        ];

        foreach ($jobs as $job) {
            Job::updateOrCreate(
                [
                    'company_id' => $company->id,
                    'job_title' => $job['job_title'],
                ],
                [
                    'category_id' => $category->id,
                    'employer_name' => $company->company_name,
                    'address' => $company->address ?? '',
                    'city' => $job['city'],
                    'province' => $job['province'],
                    'postal_code' => '',
                    'job_detail' => $job['job_description'],
                    'job_description' => $job['job_description'],
                    'salary' => $job['salary'],
                    'salary_period' => 'yearly',
                    'min_experience' => $job['min_experience'],
                    'min_education' => $job['min_education'],
                    'job_type' => $job['job_type'],
                    'keywords' => ['Canada', 'Employment', 'Career'],
                    'posted_at' => Carbon::today(),
                    'expiry_date' => Carbon::today()->addDays(30),
                    'views' => 0,
                    'status' => 'approved',
                ]
            );
        }

        $this->command->info('10 sample jobs seeded successfully.');
    }
}