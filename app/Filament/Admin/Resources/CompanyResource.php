<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\CompanyResource\Pages;
use App\Models\Company;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CompanyResource extends Resource
{
    protected static ?string $model = Company::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';

    protected static ?string $navigationLabel = 'Companies';

    protected static ?string $navigationGroup = 'Management';

    protected static ?int $navigationSort = 2;

    /*
    |--------------------------------------------------------------------------
    | FORM
    |--------------------------------------------------------------------------
    */
    public static function shouldRegisterNavigation(): bool
{
    return false;
}
    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Employer Account')
                ->description('Assign this company to an employer account.')
                ->schema([

                    Forms\Components\Select::make('user_id')
                        ->label('Select Employer')
                        ->options(fn () => User::query()
                            ->where('role', 'employer')
                            ->orderBy('name')
                            ->pluck('name', 'id'))
                        ->searchable()
                        ->preload()
                        ->required()
                        ->unique(
                            table: 'companies',
                            column: 'user_id',
                            ignoreRecord: true
                        ),

                ]),

            Forms\Components\Section::make('Company Information')
                ->schema([

                    Forms\Components\TextInput::make('company_name')
                        ->label('Company Name')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('email')
                        ->label('Company Email')
                        ->email()
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('contact_number')
                        ->label('Contact Number')
                        ->tel()
                        ->required()
                        ->maxLength(30),

                    Forms\Components\TextInput::make('website')
                        ->label('Company Website')
                        ->url()
                        ->maxLength(255),

                    Forms\Components\FileUpload::make('logo')
                        ->label('Company Logo')
                        ->image()
                        ->imageEditor()
                        ->directory('company-logos')
                        ->disk('public')
                        ->visibility('public')
                        ->maxSize(2048),

                    Forms\Components\Textarea::make('description')
                        ->label('Company Description')
                        ->rows(5)
                        ->maxLength(5000)
                        ->columnSpanFull(),

                ])->columns(2),

            Forms\Components\Section::make('Address Information')
                ->schema([

                    Forms\Components\Textarea::make('address')
                        ->label('Street Address')
                        ->rows(2)
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('city')
                        ->label('City')
                        ->required()
                        ->maxLength(100),

                    Forms\Components\TextInput::make('province')
                        ->label('Province')
                        ->required()
                        ->maxLength(100),

                    Forms\Components\TextInput::make('postal_code')
                        ->label('Postal Code')
                        ->required()
                        ->maxLength(20),

                ])->columns(2),

            Forms\Components\Section::make('Account Status')
                ->schema([

                    Forms\Components\Select::make('status')
                        ->label('Company Status')
                        ->options([
                            'pending' => 'Pending',
                            'active' => 'Active',
                            'inactive' => 'Inactive',
                            'rejected' => 'Rejected',
                        ])
                        ->default('active')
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

                Tables\Columns\ImageColumn::make('logo')
                    ->label('Logo')
                    ->circular()
                    ->disk('public'),

                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                Tables\Columns\TextColumn::make('company_name')
                    ->label('Company Name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('user.name')
                    ->label('Employer')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Company Email')
                    ->searchable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('contact_number')
                    ->label('Contact Number')
                    ->searchable(),

                Tables\Columns\TextColumn::make('city')
                    ->label('City')
                    ->searchable(),

                Tables\Columns\TextColumn::make('province')
                    ->label('Province')
                    ->searchable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'pending' => 'warning',
                        'inactive' => 'gray',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created Date')
                    ->dateTime()
                    ->sortable(),

            ])
            ->filters([

                Tables\Filters\SelectFilter::make('status')
                    ->label('Company Status')
                    ->options([
                        'pending' => 'Pending',
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                        'rejected' => 'Rejected',
                    ]),

                Tables\Filters\SelectFilter::make('user_id')
                    ->label('Employer')
                    ->options(fn () => User::query()
                        ->where('role', 'employer')
                        ->orderBy('name')
                        ->pluck('name', 'id')),

                Tables\Filters\SelectFilter::make('province')
                    ->options(fn () => Company::query()
                        ->whereNotNull('province')
                        ->distinct()
                        ->orderBy('province')
                        ->pluck('province', 'province')),

            ])
            ->actions([

                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make(),

            ])
            ->bulkActions([

                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),

            ])
            ->defaultSort('id', 'desc');
    }

    /*
    |--------------------------------------------------------------------------
    | PAGES
    |--------------------------------------------------------------------------
    */

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCompanies::route('/'),
            'create' => Pages\CreateCompany::route('/create'),
            'edit' => Pages\EditCompany::route('/{record}/edit'),
        ];
    }
}
