<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\SavedJobResource\Pages;
use App\Models\SavedJob;
use App\Models\User;
use App\Models\Job;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SavedJobResource extends Resource
{
    protected static ?string $model = SavedJob::class;

    protected static ?string $navigationIcon = 'heroicon-o-bookmark';

    protected static ?string $navigationGroup = 'Job Management';

    protected static ?string $navigationLabel = 'Saved Jobs';

    protected static ?string $modelLabel = 'Saved Job';

    protected static ?string $pluralModelLabel = 'Saved Jobs';

    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Saved Job Information')
                ->schema([
                    Forms\Components\Select::make('user_id')
                        ->label('Jobseeker')
                        ->relationship(
                            name: 'user',
                            titleAttribute: 'name',
                            modifyQueryUsing: fn (Builder $query) => $query
                                ->where('role', 'jobseeker')
                        )
                        ->searchable()
                        ->preload()
                        ->required(),

                    Forms\Components\Select::make('job_id')
                        ->label('Job')
                        ->relationship(
                            name: 'job',
                            titleAttribute: 'job_title'
                        )
                        ->searchable()
                        ->preload()
                        ->required(),

                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Jobseeker')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable(),

                Tables\Columns\TextColumn::make('user.phone')
                    ->label('Phone')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('job.job_title')
                    ->label('Job Title')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('job.company.company_name')
                    ->label('Company')
                    ->searchable()
                    ->placeholder('N/A'),

                Tables\Columns\TextColumn::make('job.city')
                    ->label('City')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('job.province')
                    ->label('Province')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Saved Date')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('user_id')
                    ->label('Jobseeker')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload(),

                Tables\Filters\SelectFilter::make('job_id')
                    ->label('Job')
                    ->relationship('job', 'job_title')
                    ->searchable()
                    ->preload(),

                Tables\Filters\Filter::make('created_at')
                    ->label('Saved Date')
                    ->form([
                        Forms\Components\DatePicker::make('from')
                            ->label('From Date'),

                        Forms\Components\DatePicker::make('until')
                            ->label('Until Date'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'] ?? null,
                                fn (Builder $query, $date) =>
                                    $query->whereDate('created_at', '>=', $date)
                            )
                            ->when(
                                $data['until'] ?? null,
                                fn (Builder $query, $date) =>
                                    $query->whereDate('created_at', '<=', $date)
                            );
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),

                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with([
                'user',
                'job.company',
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSavedJobs::route('/'),
            'create' => Pages\CreateSavedJob::route('/create'),
            'view' => Pages\ViewSavedJob::route('/{record}'),
            'edit' => Pages\EditSavedJob::route('/{record}/edit'),
        ];
    }
}
