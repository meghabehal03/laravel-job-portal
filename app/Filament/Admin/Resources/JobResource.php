<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\JobResource\Pages;
use App\Models\Job;
use App\Models\Company;
use App\Models\JobCategory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class JobResource extends Resource
{
    protected static ?string $model = Job::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationLabel = 'Job Management';

    protected static ?string $modelLabel = 'Job';

    protected static ?string $pluralModelLabel = 'Jobs';

    protected static ?string $navigationGroup = 'Job Management';

    protected static ?int $navigationSort = 1;

    /*
    |--------------------------------------------------------------------------
    | FORM
    |--------------------------------------------------------------------------
    */

    public static function form(Form $form): Form
    {
        return $form->schema([

            // BASIC JOB INFORMATION

            Forms\Components\Section::make('Basic Job Information')
                ->schema([

                    Forms\Components\Select::make('company_id')
                        ->label('Company')
                        ->options(fn () => Company::query()
                            ->orderBy('company_name')
                            ->pluck('company_name', 'id'))
                        ->searchable()
                        ->preload()
                        ->required(),

                    Forms\Components\Select::make('category_id')
                        ->label('Job Category')
                        ->options(fn () => JobCategory::query()
                            ->where('is_active', true)
                            ->orderBy('name')
                            ->pluck('name', 'id'))
                        ->searchable()
                        ->preload()
                        ->required(),

                    Forms\Components\TextInput::make('job_title')
                        ->label('Job Title')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('employer_name')
                        ->label('Employer Name')
                        ->maxLength(255),

                    Forms\Components\FileUpload::make('logo')
                        ->label('Job / Company Logo')
                        ->image()
                        ->imageEditor()
                        ->directory('job-logos')
                        ->disk('public')
                        ->visibility('public')
                        ->maxSize(2048),

                    Forms\Components\Select::make('job_type')
                        ->label('Job Type')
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
                            'apprenticeship' => 'Apprenticeship',
                        ])
                        ->searchable()
                        ->required()
                        ->native(false),

                ])->columns(2),

            // JOB LOCATION

            Forms\Components\Section::make('Job Location')
                ->schema([

                    Forms\Components\Textarea::make('address')
                        ->label('Street Address')
                        ->rows(2)
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('city')
                        ->label('City')
                        ->maxLength(100),

                    Forms\Components\TextInput::make('province')
                        ->label('Province')
                        ->maxLength(100),

                    Forms\Components\TextInput::make('postal_code')
                        ->label('Postal Code')
                        ->maxLength(20),

                ])->columns(2),

            // JOB DESCRIPTION

            Forms\Components\Section::make('Job Description')
                ->schema([

                    Forms\Components\RichEditor::make('job_detail')
                        ->label('Job Details')
                        ->toolbarButtons([
                            'bold',
                            'italic',
                            'underline',
                            'bulletList',
                            'orderedList',
                            'link',
                        ])
                        ->columnSpanFull(),

                    Forms\Components\RichEditor::make('job_description')
                        ->label('Full Job Description')
                        ->toolbarButtons([
                            'bold',
                            'italic',
                            'underline',
                            'bulletList',
                            'orderedList',
                            'link',
                        ])
                        ->columnSpanFull(),

                    Forms\Components\TagsInput::make('keywords')
                        ->label('Job Keywords')
                        ->placeholder('Add keywords')
                        ->columnSpanFull(),

                ]),

            // SALARY AND REQUIREMENTS

            Forms\Components\Section::make('Salary & Requirements')
                ->schema([

                    Forms\Components\TextInput::make('salary')
                        ->label('Salary')
                        ->numeric()
                        ->prefix('$')
                        ->minValue(0),

                    Forms\Components\Select::make('salary_period')
                        ->label('Salary Period')
                        ->options([
                            'hourly' => 'Hourly',
                            'weekly' => 'Weekly',
                            'monthly' => 'Monthly',
                            'yearly' => 'Yearly',
                        ])
                        ->native(false),

                    Forms\Components\TextInput::make('min_experience')
                        ->label('Minimum Experience')
                        ->placeholder('e.g. 2 Years')
                        ->maxLength(100),

                    Forms\Components\TextInput::make('min_education')
                        ->label('Minimum Education')
                        ->placeholder('e.g. Bachelor Degree')
                        ->maxLength(255),

                ])->columns(2),

            // JOB STATUS AND DATES

            Forms\Components\Section::make('Status & Publishing')
                ->schema([

                    Forms\Components\Select::make('status')
                        ->label('Job Status')
                        ->options([
                            'pending' => 'Pending',
                            'approved' => 'Approved',
                            'rejected' => 'Rejected',
                            'expired' => 'Expired',
                        ])
                        ->default('pending')
                        ->required()
                        ->native(false),

                    Forms\Components\DatePicker::make('posted_at')
                        ->label('Posted Date')
                        ->default(now())
                        ->native(false),

                    Forms\Components\DatePicker::make('expiry_date')
                        ->label('Expiry Date')
                        ->native(false)
                        ->afterOrEqual('posted_at'),

                    Forms\Components\TextInput::make('views')
                        ->label('Total Views')
                        ->numeric()
                        ->default(0)
                        ->minValue(0),

                ])->columns(2),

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

                Tables\Columns\ImageColumn::make('logo')
                    ->label('Logo')
                    ->circular()
                    ->disk('public'),

                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                Tables\Columns\TextColumn::make('job_title')
                    ->label('Job Title')
                    ->searchable()
                    ->sortable()
                    ->limit(35)
                    ->tooltip(fn (Job $record) => $record->job_title),

                Tables\Columns\TextColumn::make('company.company_name')
                    ->label('Company')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('category.name')
                    ->label('Category')
                    ->sortable(),

                Tables\Columns\TextColumn::make('employer_name')
                    ->label('Employer')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('city')
                    ->label('City')
                    ->searchable(),

                Tables\Columns\TextColumn::make('province')
                    ->label('Province')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('job_type')
                    ->label('Job Type')
                    ->badge()
                    ->formatStateUsing(fn ($state) =>
                        str($state)->replace('_', ' ')->title()
                    ),

                Tables\Columns\TextColumn::make('salary')
                    ->label('Salary')
                    ->money('CAD')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'approved' => 'success',
                        'pending' => 'warning',
                        'rejected' => 'danger',
                        'expired' => 'gray',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('views')
                    ->label('Views')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('posted_at')
                    ->label('Posted Date')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('expiry_date')
                    ->label('Expiry Date')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(),

            ])
            ->filters([

                Tables\Filters\SelectFilter::make('status')
                    ->label('Job Status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                        'expired' => 'Expired',
                    ]),

                Tables\Filters\SelectFilter::make('company_id')
                    ->label('Company')
                    ->options(fn () => Company::query()
                        ->orderBy('company_name')
                        ->pluck('company_name', 'id'))
                    ->searchable(),

                Tables\Filters\SelectFilter::make('category_id')
                    ->label('Job Category')
                    ->options(fn () => JobCategory::query()
                        ->orderBy('name')
                        ->pluck('name', 'id'))
                    ->searchable(),

                Tables\Filters\SelectFilter::make('job_type')
                    ->label('Job Type')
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
                        'apprenticeship' => 'Apprenticeship',
                    ]),

                Tables\Filters\SelectFilter::make('province')
                    ->label('Province')
                    ->options(fn () => Job::query()
                        ->whereNotNull('province')
                        ->distinct()
                        ->orderBy('province')
                        ->pluck('province', 'province')),

            ])
            ->actions([

                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation(),

            ])
            ->bulkActions([

                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),

            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListJobs::route('/'),
            'create' => Pages\CreateJob::route('/create'),
            'edit' => Pages\EditJob::route('/{record}/edit'),
        ];
    }
}
