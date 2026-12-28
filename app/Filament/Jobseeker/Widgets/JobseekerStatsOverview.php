<?php

namespace App\Filament\Jobseeker\Widgets;

use App\Models\JobApplication;
use App\Models\Resume;
use App\Models\SavedJob;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class JobseekerStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $userId = Auth::id();

        $applications = JobApplication::where('user_id', $userId);

        return [
            Stat::make('Total Applications', (clone $applications)->count())
                ->description('Jobs you have applied for')
                ->icon('heroicon-o-document-text')
                ->color('primary'),

            Stat::make('Pending Applications', (clone $applications)->where('status', 'pending')->count())
                ->description('Waiting for employer review')
                ->icon('heroicon-o-clock')
                ->color('warning'),

            Stat::make('Reviewed Applications', (clone $applications)->where('status', 'reviewed')->count())
                ->description('Applications reviewed')
                ->icon('heroicon-o-eye')
                ->color('info'),

            Stat::make('Shortlisted', (clone $applications)->where('status', 'shortlisted')->count())
                ->description('You have been shortlisted')
                ->icon('heroicon-o-user-group')
                ->color('success'),

            Stat::make('Hired', (clone $applications)->where('status', 'hired')->count())
                ->description('Successful applications')
                ->icon('heroicon-o-check-circle')
                ->color('success'),

            Stat::make('Saved Jobs', SavedJob::where('user_id', $userId)->count())
                ->description('Jobs saved for later')
                ->icon('heroicon-o-bookmark')
                ->color('info'),

            Stat::make('My Resumes', Resume::where('user_id', $userId)->count())
                ->description('Uploaded resumes')
                ->icon('heroicon-o-document')
                ->color('primary'),
        ];
    }
}
