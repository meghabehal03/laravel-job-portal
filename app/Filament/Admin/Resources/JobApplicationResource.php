<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\JobApplicationResource\Pages;
use App\Models\JobApplication;
use App\Models\Job;
use App\Models\User;
use App\Models\Resume;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class JobApplicationResource extends Resource
{
    protected static ?string $model = JobApplication::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-check';

    protected static ?string $navigationLabel = 'Job Applications';

    protected static ?string $modelLabel = 'Job Application';

    protected static ?string $pluralModelLabel = 'Job Applications';

    protected static ?string $navigationGroup = 'Job Management';

    protected static ?int $navigationSort = 2;

    /*
    |--------------------------------------------------------------------------
    | FORM
    |--------------------------------------------------------------------------
    */

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Application Information')
                ->schema([

                    Forms\Components\Select::make('user_id')
                        ->label('Applicant')
                        ->options(fn () => User::query()
                            ->where('role', 'jobseeker')
                            ->orderBy('name')
                            ->get()
                            ->mapWithKeys(fn ($user) => [
                                $user->id => $user->name . ' (' . $user->email . ')',
                            ]))
                        ->searchable()
                        ->preload()
                        ->required(),

                    Forms\Components\Select::make('job_id')
                        ->label('Applied Job')
                        ->options(fn () => Job::query()
                            ->with('company')
                            ->orderBy('job_title')
                            ->get()
                            ->mapWithKeys(fn ($job) => [
                                $job->id => $job->job_title . ' - ' .
                                    ($job->company?->company_name ?? 'No Company'),
                            ]))
                        ->searchable()
                        ->preload()
                        ->required(),

                    Forms\Components\Select::make('resume_id')
                        ->label('Applicant Resume')
                        ->options(fn () => Resume::query()
                            ->with('user')
                            ->orderBy('title')
                            ->get()
                            ->mapWithKeys(fn ($resume) => [
                                $resume->id => ($resume->title ?: $resume->original_name)
                                    . ' - ' . ($resume->user?->name ?? 'Unknown Applicant'),
                            ]))
                        ->searchable()
                        ->preload()
                        ->nullable(),

                    Forms\Components\DateTimePicker::make('applied_at')
                        ->label('Applied Date')
                        ->default(now())
                        ->native(false),

                    Forms\Components\Textarea::make('cover_letter')
                        ->label('Cover Letter')
                        ->rows(6)
                        ->columnSpanFull(),

                ])->columns(2),

            Forms\Components\Section::make('Application Status')
                ->schema([

                    Forms\Components\Select::make('status')
                        ->label('Status')
                        ->options([
                            'pending' => 'Pending',
                            'reviewed' => 'Reviewed',
                            'shortlisted' => 'Shortlisted',
                            'rejected' => 'Rejected',
                            'hired' => 'Hired',
                        ])
                        ->default('pending')
                        ->required()
                        ->native(false),

                ]),

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TABLE
    |--------------------------------------------------------------------------
    */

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
                    ->label('Applicant Email')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('user.phone')
                    ->label('Phone')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('job.job_title')
                    ->label('Job Title')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('job.company.company_name')
                    ->label('Company')
                    ->searchable(),

                Tables\Columns\TextColumn::make('resume.original_name')
                    ->label('Resume')
                    ->placeholder('Not attached')
                    ->limit(30),

                Tables\Columns\TextColumn::make('status')
                    ->label('Application Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'reviewed' => 'info',
                        'shortlisted' => 'success',
                        'rejected' => 'danger',
                        'hired' => 'success',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('applied_at')
                    ->label('Applied Date')
                    ->dateTime('d M Y h:i A')
                    ->sortable(),

            ])
            ->filters([

                Tables\Filters\SelectFilter::make('status')
                    ->label('Application Status')
                    ->options([
                        'pending' => 'Pending',
                        'reviewed' => 'Reviewed',
                        'shortlisted' => 'Shortlisted',
                        'rejected' => 'Rejected',
                        'hired' => 'Hired',
                    ]),

                Tables\Filters\SelectFilter::make('job_id')
                    ->label('Job')
                    ->relationship('job', 'job_title')
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('user_id')
                    ->label('Applicant')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),

            ])
            ->actions([

                Tables\Actions\ViewAction::make(),

                Tables\Actions\Action::make('download_resume')
                    ->label('View Resume')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->url(fn (JobApplication $record) =>
                        $record->resume && filled($record->resume->file_path)
                            ? Storage::disk('public')->url($record->resume->file_path)
                            : null
                    )
                    ->openUrlInNewTab()
                    ->visible(fn (JobApplication $record) =>
                        filled($record->resume?->file_path)
                    ),

                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation(),

            ])
            ->bulkActions([

                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),

            ])
            ->defaultSort('applied_at', 'desc');
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public static function getRelations(): array
    {
        return [];
    }

    /*
    |--------------------------------------------------------------------------
    | PAGES
    |--------------------------------------------------------------------------
    */

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJobApplications::route('/'),
            'create' => Pages\CreateJobApplication::route('/create'),
            'view' => Pages\ViewJobApplication::route('/{record}'),
            'edit' => Pages\EditJobApplication::route('/{record}/edit'),
        ];
    }
}