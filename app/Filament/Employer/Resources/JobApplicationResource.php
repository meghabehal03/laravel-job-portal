<?php

namespace App\Filament\Employer\Resources;

use App\Filament\Employer\Resources\JobApplicationResource\Pages;
use App\Models\JobApplication;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class JobApplicationResource extends Resource
{
    protected static ?string $model = JobApplication::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Applications';

    protected static ?string $modelLabel = 'Application';

    protected static ?string $pluralModelLabel = 'Job Applications';

    protected static ?string $navigationGroup = 'Job Management';

    protected static ?int $navigationSort = 2;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('job.company', function (Builder $query) {
                $query->where('user_id', Auth::id());
            })
            ->with(['user', 'job.company', 'resume']);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function form(\Filament\Forms\Form $form): \Filament\Forms\Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Applicant')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable(),

                Tables\Columns\TextColumn::make('user.phone')
                    ->label('Phone')
                    ->placeholder('N/A'),

                Tables\Columns\TextColumn::make('job.job_title')
                    ->label('Applied Job')
                    ->searchable(),

                Tables\Columns\TextColumn::make('job.company.company_name')
                    ->label('Company'),

                Tables\Columns\TextColumn::make('resume.original_name')
                    ->label('Resume')
                    ->placeholder('No Resume'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'reviewed' => 'info',
                        'shortlisted' => 'success',
                        'hired' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('applied_at')
                    ->label('Applied Date')
                    ->dateTime('d M Y')
                    ->sortable(),

            ])
            ->defaultSort('applied_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'reviewed' => 'Reviewed',
                        'shortlisted' => 'Shortlisted',
                        'rejected' => 'Rejected',
                        'hired' => 'Hired',
                    ]),
            ])
            ->actions([

                Tables\Actions\ViewAction::make(),

                Tables\Actions\Action::make('downloadResume')
                    ->label('Download Resume')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->url(fn (JobApplication $record) =>
                        $record->resume && $record->resume->file_path
                            ? Storage::disk('public')->url($record->resume->file_path)
                            : null
                    )
                    ->openUrlInNewTab()
                    ->visible(fn (JobApplication $record) =>
                        !empty($record->resume?->file_path)
                    ),

                Tables\Actions\Action::make('updateStatus')
                    ->label('Update Status')
                    ->icon('heroicon-o-pencil-square')
                    ->color('primary')
                    ->form([
                        Forms\Components\Select::make('status')
                            ->label('Application Status')
                            ->options([
                                'pending' => 'Pending',
                                'reviewed' => 'Reviewed',
                                'shortlisted' => 'Shortlisted',
                                'rejected' => 'Rejected',
                                'hired' => 'Hired',
                            ])
                            ->required(),
                    ])
                    ->fillForm(fn (JobApplication $record): array => [
                        'status' => $record->status,
                    ])
                    ->action(function (JobApplication $record, array $data) {
                        $record->update([
                            'status' => $data['status'],
                        ]);
                    })
                    ->successNotificationTitle('Application status updated'),

            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJobApplications::route('/'),
            'view' => Pages\ViewJobApplication::route('/{record}'),
        ];
    }
}
