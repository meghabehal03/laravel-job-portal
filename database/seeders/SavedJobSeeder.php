<?php

namespace Database\Seeders;

use App\Models\SavedJob;
use App\Models\User;
use App\Models\Job;
use Illuminate\Database\Seeder;

class SavedJobSeeder extends Seeder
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
            $this->command->warn('No active jobseekers found. Saved Jobs not seeded.');
            return;
        }

        if ($jobs->isEmpty()) {
            $this->command->warn('No jobs found. Saved Jobs not seeded.');
            return;
        }

        $totalCreated = 0;

        foreach ($jobseekers as $index => $jobseeker) {

            // Each jobseeker saves up to 3 jobs.
            $selectedJobs = $jobs
                ->slice(($index * 3) % $jobs->count(), 3);

            // Fill remaining jobs if slice returns fewer than 3.
            if ($selectedJobs->count() < 3) {
                $selectedJobs = $selectedJobs
                    ->merge($jobs->take(3 - $selectedJobs->count()));
            }

            foreach ($selectedJobs as $job) {

                $savedJob = SavedJob::firstOrCreate([
                    'user_id' => $jobseeker->id,
                    'job_id' => $job->id,
                ]);

                if ($savedJob->wasRecentlyCreated) {
                    $totalCreated++;
                }
            }
        }

        $this->command->info(
            "Saved Jobs seeding completed. {$totalCreated} new records created."
        );
    }
}
