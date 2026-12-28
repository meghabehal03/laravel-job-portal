<?php

namespace App\Filament\Jobseeker\Widgets;

use App\Models\JobApplication;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\Auth;

class RecentApplications extends BaseWidget
{
    protected static ?string $heading = 'Recent Job Applications';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                JobApplication::query()
                    ->where('user_id', Auth::id())
                    ->with(['job.company'])
                    ->latest('applied_at')
            )
            ->columns([
                Tables\Columns\TextColumn::make('job.job_title')
                    ->label('Job Title')
                    ->searchable(),

                Tables\Columns\TextColumn::make('job.company.company_name')
                    ->label('Company'),

                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'pending',
                        'info' => 'reviewed',
                        'primary' => 'shortlisted',
                        'success' => 'hired',
                        'danger' => 'rejected',
                    ]),

                Tables\Columns\TextColumn::make('applied_at')
                    ->label('Applied Date')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->defaultSort('applied_at', 'desc')
            ->paginated([5]);
    }
}
