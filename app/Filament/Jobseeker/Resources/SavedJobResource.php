<?php

namespace App\Filament\Jobseeker\Resources;

use App\Filament\Jobseeker\Resources\SavedJobResource\Pages;
use App\Models\SavedJob;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class SavedJobResource extends Resource
{
    protected static ?string $model = SavedJob::class;

    protected static ?string $navigationIcon = 'heroicon-o-bookmark';

    protected static ?string $navigationLabel = 'Saved Jobs';

    protected static ?string $navigationGroup = 'Jobseeker';

    protected static ?int $navigationSort = 5;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('user_id', Auth::id())
            ->with(['job.company', 'job.category']);
    }

    public static function canCreate(): bool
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
                Tables\Columns\TextColumn::make('job.job_title')
                    ->label('Job Title')
                    ->searchable(),

                Tables\Columns\TextColumn::make('job.company.company_name')
                    ->label('Company'),

                Tables\Columns\TextColumn::make('job.city')
                    ->label('City'),

                Tables\Columns\TextColumn::make('job.province')
                    ->label('Province'),

                Tables\Columns\TextColumn::make('job.salary')
                    ->money('CAD')
                    ->placeholder('Not specified'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Saved Date')
                    ->date('d M Y'),
            ])
            ->actions([
                Tables\Actions\DeleteAction::make()
                    ->label('Remove')
                    ->requiresConfirmation(),
            ])
            ->bulkActions([])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSavedJobs::route('/'),
        ];
    }
}
