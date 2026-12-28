<?php

namespace App\Filament\Admin\Widgets;

use App\Models\User;
use App\Models\Company;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\SavedJob;
use App\Models\Resume;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Users', User::count())
                ->description('All registered users')
                ->icon('heroicon-o-users')
                ->color('primary')
                ->url(route('filament.admin.resources.users.index')),

            Stat::make('Employers', User::where('role', 'employer')->count())
                ->icon('heroicon-o-building-office')
                ->color('info')
                ->url(route('filament.admin.resources.users.index')),

            Stat::make('Jobseekers', User::where('role', 'jobseeker')->count())
                ->icon('heroicon-o-user-group')
                ->color('success')
                ->url(route('filament.admin.resources.users.index')),

            Stat::make('Companies', Company::count())
                ->icon('heroicon-o-building-office-2')
                ->color('warning')
                ->url(route('filament.admin.resources.companies.index')),

            Stat::make('Total Jobs', Job::count())
                ->icon('heroicon-o-briefcase')
                ->color('primary')
                ->url(route('filament.admin.resources.jobs.index')),

            Stat::make('Pending Jobs', Job::where('status', 'pending')->count())
                ->icon('heroicon-o-clock')
                ->color('warning')
                ->url(route('filament.admin.resources.jobs.index')),

            Stat::make('Approved Jobs', Job::where('status', 'approved')->count())
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->url(route('filament.admin.resources.jobs.index')),

            Stat::make('Applications', JobApplication::count())
                ->icon('heroicon-o-document-text')
                ->color('info')
                ->url(route('filament.admin.resources.job-applications.index')),

            Stat::make('Pending Applications', JobApplication::where('status', 'pending')->count())
                ->icon('heroicon-o-clock')
                ->color('warning')
                ->url(route('filament.admin.resources.job-applications.index')),

            Stat::make('Saved Jobs', SavedJob::count())
                ->icon('heroicon-o-bookmark')
                ->color('success')
                ->url(route('filament.admin.resources.saved-jobs.index')),

            Stat::make('Resumes', Resume::count())
                ->icon('heroicon-o-document-arrow-up')
                ->color('info')
                ->url(route('filament.admin.resources.resumes.index')),
        ];
    }
}
