<?php

namespace App\Filament\Employer\Widgets;

use App\Models\Job;
use App\Models\JobApplication;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class EmployerStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $company = Auth::user()?->company;
        $companyId = $company?->id;

        if (!$companyId) {
            return [
                Stat::make('Total Jobs', 0),
                Stat::make('Pending Jobs', 0),
                Stat::make('Approved Jobs', 0),
                Stat::make('Rejected Jobs', 0),
                Stat::make('Total Applications', 0),
                Stat::make('Pending Applications', 0),
                Stat::make('Shortlisted Candidates', 0),
                Stat::make('Hired Candidates', 0),
            ];
        }

        $jobs = Job::where('company_id', $companyId);

        $applications = JobApplication::whereHas('job', function ($query) use ($companyId) {
            $query->where('company_id', $companyId);
        });

        return [
            Stat::make('Total Jobs', (clone $jobs)->count())
                ->description('All posted jobs')
                ->color('primary')
                ->icon('heroicon-o-briefcase'),

            Stat::make('Pending Jobs', (clone $jobs)->where('status', 'pending')->count())
                ->description('Waiting for approval')
                ->color('warning')
                ->icon('heroicon-o-clock'),

            Stat::make('Approved Jobs', (clone $jobs)->where('status', 'approved')->count())
                ->description('Active approved jobs')
                ->color('success')
                ->icon('heroicon-o-check-circle'),

            Stat::make('Rejected Jobs', (clone $jobs)->where('status', 'rejected')->count())
                ->description('Rejected job posts')
                ->color('danger')
                ->icon('heroicon-o-x-circle'),

            Stat::make('Total Applications', (clone $applications)->count())
                ->description('Applications received')
                ->color('primary')
                ->icon('heroicon-o-document-text'),

            Stat::make('Pending Applications', (clone $applications)->where('status', 'pending')->count())
                ->description('Awaiting review')
                ->color('warning')
                ->icon('heroicon-o-clock'),

            Stat::make('Shortlisted Candidates', (clone $applications)->where('status', 'shortlisted')->count())
                ->description('Candidates shortlisted')
                ->color('info')
                ->icon('heroicon-o-user-group'),

            Stat::make('Hired Candidates', (clone $applications)->where('status', 'hired')->count())
                ->description('Successfully hired')
                ->color('success')
                ->icon('heroicon-o-check-badge'),
        ];
    }
}
