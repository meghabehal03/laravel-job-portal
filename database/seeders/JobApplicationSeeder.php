<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Job;
use App\Models\Resume;
use App\Models\JobApplication;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class JobApplicationSeeder extends Seeder
{
    public function run(): void
    {
        $jobseekers = User::where('role', 'jobseeker')
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        $jobs = Job::where('status', 'approved')
            ->orderBy('id')
            ->get();

        // If no approved jobs exist, use available jobs.
        if ($jobs->isEmpty()) {
            $jobs = Job::orderBy('id')->get();
        }

        if ($jobseekers->isEmpty()) {
            $this->command->warn('No active jobseekers found. Create jobseeker accounts first.');
            return;
        }

        if ($jobs->isEmpty()) {
            $this->command->warn('No jobs found. Create jobs first.');
            return;
        }

        $statuses = [
            'pending',
            'reviewed',
            'shortlisted',
            'rejected',
            'hired',
        ];

        $coverLetters = [
            'I am interested in this position and believe my skills and experience make me a suitable candidate. I would appreciate the opportunity to discuss my application.',

            'I am excited to apply for this opportunity. I am confident that my background and abilities would allow me to contribute positively to your organization.',

            'Please consider my application for this position. I am enthusiastic about joining your team and contributing to its success.',
        ];

        $created = 0;

        foreach ($jobseekers as $jobseeker) {

            // Only use resumes belonging to this jobseeker.
            $resume = Resume::where('user_id', $jobseeker->id)
                ->orderByDesc('is_default')
                ->first();

            // Create up to 3 applications per jobseeker.
            foreach ($jobs->take(3) as $index => $job) {

                $applicationDate = Carbon::now()->subDays(
                    ($jobseeker->id + $job->id) % 30
                );

                $application = JobApplication::firstOrCreate(
                    [
                        'user_id' => $jobseeker->id,
                        'job_id' => $job->id,
                    ],
                    [
                        'resume_id' => $resume?->id,
                        'cover_letter' => $coverLetters[
                            ($jobseeker->id + $index) % count($coverLetters)
                        ],
                        'status' => $statuses[
                            ($jobseeker->id + $index) % count($statuses)
                        ],
                        'applied_at' => $applicationDate,
                    ]
                );

                if ($application->wasRecentlyCreated) {
                    $created++;
                }
            }
        }

        $this->command->info(
            "Job applications seeded successfully. New records: {$created}"
        );
    }
}
