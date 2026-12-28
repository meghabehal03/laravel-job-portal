<?php

namespace App\Filament\Employer\Resources;

use App\Filament\Employer\Resources\JobResource\Pages;
use App\Models\Job;
use App\Models\JobCategory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class JobResource extends Resource
{
    protected static ?string $model = Job::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationLabel = 'Manage Jobs';

    protected static ?string $modelLabel = 'Job';

    protected static ?string $pluralModelLabel = 'My Jobs';

    protected static ?string $navigationGroup = 'Job Management';

    protected static ?int $navigationSort = 1;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('company', function (Builder $query) {
                $query->where('user_id', Auth::id());
            })
            ->withCount('applications');
    }

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Job Information')
                ->schema([

                    Forms\Components\TextInput::make('job_title')
                        ->label('Job Title')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\Select::make('category_id')
                        ->label('Job Category')
                        ->options(
                            JobCategory::where('is_active', true)
                                ->orderBy('name')
                                ->pluck('name', 'id')
                        )
                        ->searchable()
                        ->required(),

                    Forms\Components\TextInput::make('city')
                        ->required(),

                    Forms\Components\TextInput::make('province')
                        ->required(),

                    Forms\Components\TextInput::make('address'),

                    Forms\Components\TextInput::make('postal_code'),

                    Forms\Components\Select::make('job_type')
                        ->options([
                            'full_time' => 'Full Time',
                            'part_time' => 'Part Time',
                            'permanent' => 'Permanent',
                            'contract' => 'Contract',
                            'temporary' => 'Temporary',
                            'internship' => 'Internship',
                            'freelance' => 'Freelance',
                            'casual' => 'Casual',
                            'seasonal' => 'Seasonal',
                            'volunteer' => 'Volunteer',
                        ])
                        ->required(),

                ])->columns(2),

            Forms\Components\Section::make('Salary & Requirements')
                ->schema([

                    Forms\Components\TextInput::make('salary')
                        ->numeric()
                        ->prefix('$'),

                    Forms\Components\Select::make('salary_period')
                        ->options([
                            'hourly' => 'Hourly',
                            'weekly' => 'Weekly',
                            'monthly' => 'Monthly',
                            'yearly' => 'Yearly',
                        ])
                        ->default('yearly'),

                    Forms\Components\TextInput::make('min_experience')
                        ->label('Minimum Experience'),

                    Forms\Components\TextInput::make('min_education')
                        ->label('Minimum Education'),

                    Forms\Components\TagsInput::make('keywords')
                        ->placeholder('Add job keywords')
                        ->columnSpanFull(),

                ])->columns(2),

            Forms\Components\Section::make('Job Description')
                ->schema([

                    Forms\Components\RichEditor::make('job_detail')
                        ->label('Job Details')
                        ->columnSpanFull(),

                    Forms\Components\RichEditor::make('job_description')
                        ->label('Job Description')
                        ->columnSpanFull(),

                ]),

            Forms\Components\Section::make('Application Deadline')
                ->schema([

                    Forms\Components\DatePicker::make('expiry_date')
                        ->label('Expiry Date')
                        ->required()
                        ->minDate(now()->toDateString()),

                ]),

            Forms\Components\Placeholder::make('approval_note')
                ->label('Approval')
                ->content('New jobs and significant edits require Admin approval. The job status is managed by Admin.'),

        ]);
    }

    public static function mutateFormDataBeforeCreate(array $data): array
    {
        $company = Auth::user()->company;

        abort_unless($company, 403, 'Company profile not found.');

        $data['company_id'] = $company->id;
        $data['employer_name'] = $company->company_name;
        $data['logo'] = $company->logo;
        $data['status'] = 'pending';
        $data['posted_at'] = now()->toDateString();
        $data['views'] = 0;

        return $data;
    }

    public static function mutateFormDataBeforeSave(array $data): array
    {
        unset(
            $data['company_id'],
            $data['employer_name'],
            $data['status'],
            $data['posted_at'],
            $data['views']
        );

        return $data;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                Tables\Columns\TextColumn::make('job_title')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('category.name')
                    ->label('Category'),

                Tables\Columns\TextColumn::make('city'),

                Tables\Columns\TextColumn::make('province'),

                Tables\Columns\TextColumn::make('job_type')
                    ->badge(),

                Tables\Columns\TextColumn::make('salary')
                    ->money('CAD'),

                Tables\Columns\TextColumn::make('applications_count')
                    ->label('Applications')
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'approved' => 'success',
                        'pending' => 'warning',
                        'rejected' => 'danger',
                        'expired' => 'gray',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Posted Date')
                    ->date('d M Y')
                    ->sortable(),

            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                        'expired' => 'Expired',
                    ]),
            ])
            ->actions([

                Tables\Actions\ViewAction::make(),

                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make(),

            ]);
    }

    public static function canCreate(): bool
    {
        return Auth::user()?->company !== null;
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJobs::route('/'),
            'create' => Pages\CreateJob::route('/create'),
            'view' => Pages\ViewJob::route('/{record}'),
            'edit' => Pages\EditJob::route('/{record}/edit'),
        ];
    }
}
