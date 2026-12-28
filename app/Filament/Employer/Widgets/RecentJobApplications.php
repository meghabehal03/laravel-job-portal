<?php

namespace App\Filament\Employer\Widgets;

use App\Models\JobApplication;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RecentJobApplications extends BaseWidget
{
    protected static ?string $heading = 'Recent Job Applications';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $companyId = Auth::user()?->company?->id;

        return $table
            ->query(
                JobApplication::query()
                    ->whereHas('job', function ($query) use ($companyId) {
                        $query->where('company_id', $companyId);
                    })
                    ->with(['user', 'job', 'resume'])
                    ->latest('applied_at')
            )
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Applicant')
                    ->searchable(),

                Tables\Columns\TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable(),

                Tables\Columns\TextColumn::make('job.job_title')
                    ->label('Job Title')
                    ->searchable(),

                Tables\Columns\TextColumn::make('resume.original_name')
                    ->label('Resume')
                    ->placeholder('No resume'),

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
            ->actions([
                Tables\Actions\Action::make('download_resume')
                    ->label('Download Resume')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->visible(fn ($record) => filled($record->resume?->file_path))
                    ->action(function ($record) {
                        return Storage::disk('public')->download(
                            $record->resume->file_path,
                            $record->resume->original_name
                        );
                    }),
            ])
            ->defaultSort('applied_at', 'desc')
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5);
    }
}
