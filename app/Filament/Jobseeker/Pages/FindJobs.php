<?php

namespace App\Filament\Jobseeker\Pages;

use App\Models\Job;
use App\Models\Resume;
use App\Models\SavedJob;
use App\Models\JobApplication;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Forms;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Filament\Notifications\Notification;

class FindJobs extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-magnifying-glass';
    protected static ?string $navigationLabel = 'Find Jobs';
    protected static ?string $title = 'Find Jobs';
    protected static ?int $navigationSort = 6;

    protected static string $view = 'filament.jobseeker.pages.find-jobs';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Job::query()
                    ->where('status', 'approved')
                    ->where(function ($query) {
                        $query->whereNull('expiry_date')
                            ->orWhereDate('expiry_date', '>=', today());
                    })
                    ->with(['company', 'category'])
            )
            ->columns([
                Tables\Columns\TextColumn::make('job_title')
                    ->label('Job Title')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('company.company_name')
                    ->label('Company')
                    ->searchable(),

                Tables\Columns\TextColumn::make('category.name')
                    ->label('Category')
                    ->placeholder('N/A'),

                Tables\Columns\TextColumn::make('city')
                    ->searchable(),

                Tables\Columns\TextColumn::make('province'),

                Tables\Columns\TextColumn::make('salary')
                    ->money('CAD')
                    ->placeholder('Not specified'),

                Tables\Columns\TextColumn::make('job_type')
                    ->badge(),

                Tables\Columns\TextColumn::make('posted_at')
                    ->date('d M Y'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('province')
                    ->options(fn () => Job::query()
                        ->where('status', 'approved')
                        ->whereNotNull('province')
                        ->distinct()
                        ->orderBy('province')
                        ->pluck('province', 'province')
                        ->toArray()),

                Tables\Filters\SelectFilter::make('job_type')
                    ->options(fn () => Job::query()
                        ->where('status', 'approved')
                        ->whereNotNull('job_type')
                        ->distinct()
                        ->orderBy('job_type')
                        ->pluck('job_type', 'job_type')
                        ->toArray()),
            ])
            ->actions([
                Tables\Actions\Action::make('save_job')
                    ->label('Save Job')
                    ->icon('heroicon-o-bookmark')
                    ->color('gray')
                    ->visible(fn (Job $record) => ! SavedJob::where('user_id', Auth::id())
                        ->where('job_id', $record->id)
                        ->exists())
                    ->action(function (Job $record) {
                        SavedJob::firstOrCreate([
                            'user_id' => Auth::id(),
                            'job_id' => $record->id,
                        ]);

                        Notification::make()
                            ->title('Job saved successfully')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('apply')
                    ->label('Apply Now')
                    ->icon('heroicon-o-paper-airplane')
                    ->color('primary')
                    ->visible(fn (Job $record) => ! JobApplication::where('user_id', Auth::id())
                        ->where('job_id', $record->id)
                        ->exists())
                    ->form([
                        Forms\Components\Select::make('resume_id')
                            ->label('Select Resume')
                            ->options(fn () => Resume::where('user_id', Auth::id())
                                ->orderByDesc('is_default')
                                ->pluck('title', 'id')
                                ->toArray())
                            ->required(),

                        Forms\Components\Textarea::make('cover_letter')
                            ->label('Cover Letter')
                            ->rows(5),
                    ])
                    ->action(function (Job $record, array $data) {
                        $resume = Resume::where('user_id', Auth::id())
                            ->findOrFail($data['resume_id']);

                        JobApplication::create([
                            'job_id' => $record->id,
                            'user_id' => Auth::id(),
                            'resume_id' => $resume->id,
                            'cover_letter' => $data['cover_letter'] ?? null,
                            'status' => 'pending',
                            'applied_at' => now(),
                        ]);

                        Notification::make()
                            ->title('Application submitted successfully!')
                            ->success()
                            ->send();
                    }),
            ])
            ->defaultSort('posted_at', 'desc')
            ->paginated([10, 25, 50]);
    }
}
