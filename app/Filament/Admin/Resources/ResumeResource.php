<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ResumeResource\Pages;
use App\Models\Resume;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class ResumeResource extends Resource
{
    protected static ?string $model = Resume::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'User Management';

    protected static ?string $navigationLabel = 'Resumes';

    protected static ?string $modelLabel = 'Resume';

    protected static ?string $pluralModelLabel = 'Resumes';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Resume Information')
                ->schema([
                    Forms\Components\Select::make('user_id')
                        ->label('Jobseeker')
                        ->relationship(
                            name: 'user',
                            titleAttribute: 'name',
                            modifyQueryUsing: fn (Builder $query) =>
                                $query->where('role', 'jobseeker')
                        )
                        ->searchable()
                        ->preload()
                        ->required(),

                    Forms\Components\TextInput::make('title')
                        ->label('Resume Title')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('original_name')
                        ->label('Original File Name')
                        ->maxLength(255),

                    Forms\Components\FileUpload::make('file_path')
                        ->label('Upload Resume')
                        ->disk('public')
                        ->directory('resumes')
                        ->acceptedFileTypes([
                            'application/pdf',
                            'application/msword',
                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                        ])
                        ->maxSize(10240)
                        ->downloadable()
                        ->openable()
                        ->required(fn (string $operation) => $operation === 'create'),

                    Forms\Components\Toggle::make('is_default')
                        ->label('Default Resume')
                        ->default(false),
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

                Tables\Columns\TextColumn::make('title')
                    ->label('Resume Title')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('original_name')
                    ->label('File Name')
                    ->searchable()
                    ->limit(30),

                Tables\Columns\IconColumn::make('is_default')
                    ->label('Default')
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Uploaded Date')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('user_id')
                    ->label('Jobseeker')
                    ->relationship(
                        'user',
                        'name',
                        fn (Builder $query) =>
                            $query->where('role', 'jobseeker')
                    )
                    ->searchable()
                    ->preload(),

                Tables\Filters\TernaryFilter::make('is_default')
                    ->label('Default Resume'),
            ])
            ->actions([
                Tables\Actions\Action::make('download')
                    ->label('Download')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->url(fn (Resume $record) =>
                        Storage::disk('public')->url($record->file_path)
                    )
                    ->openUrlInNewTab()
                    ->visible(fn (Resume $record) =>
                        !empty($record->file_path)
                    ),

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
            ->with('user');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListResumes::route('/'),
            'create' => Pages\CreateResume::route('/create'),
            'edit' => Pages\EditResume::route('/{record}/edit'),
        ];
    }
}
