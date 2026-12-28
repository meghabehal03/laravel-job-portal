<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Users';

    protected static ?string $navigationGroup = 'User Management';

    protected static ?int $navigationSort = 1;

    /*
    |--------------------------------------------------------------------------
    | FORM
    |--------------------------------------------------------------------------
    */

    public static function form(Form $form): Form
    {
        return $form->schema([

            // PERSONAL INFORMATION

            Forms\Components\Section::make('Personal Information')
                ->schema([

                    Forms\Components\TextInput::make('first_name')
                        ->label('First Name')
                        ->required()
                        ->maxLength(100),

                    Forms\Components\TextInput::make('last_name')
                        ->label('Last Name')
                        ->required()
                        ->maxLength(100),

                    Forms\Components\TextInput::make('name')
                        ->label('Full Name')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\Select::make('gender')
                        ->label('Gender')
                        ->options([
                            'male' => 'Male',
                            'female' => 'Female',
                            'other' => 'Other',
                            'prefer_not_to_say' => 'Prefer not to say',
                        ])
                        ->native(false),

                    Forms\Components\DatePicker::make('date_of_birth')
                        ->label('Date of Birth')
                        ->maxDate(now())
                        ->native(false),

                    Forms\Components\FileUpload::make('profile_photo')
                        ->label('Profile Photo')
                        ->image()
                        ->imageEditor()
                        ->directory('profile-photos')
                        ->disk('public')
                        ->visibility('public')
                        ->maxSize(2048),

                ])
                ->columns(2),

            // CONTACT INFORMATION

            Forms\Components\Section::make('Contact Information')
                ->schema([

                    Forms\Components\TextInput::make('email')
                        ->label('Email Address')
                        ->email()
                        ->required()
                        ->unique(
                            table: 'users',
                            column: 'email',
                            ignoreRecord: true
                        )
                        ->maxLength(255),

                    Forms\Components\TextInput::make('phone')
                        ->label('Phone Number')
                        ->tel()
                        ->maxLength(30),

                    Forms\Components\TextInput::make('linkedin_url')
                        ->label('LinkedIn Profile URL')
                        ->url()
                        ->maxLength(255),

                ])
                ->columns(2),

            // ADDRESS INFORMATION

            Forms\Components\Section::make('Address Information')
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

                ])
                ->columns(2),

            // PROFESSIONAL INFORMATION

            Forms\Components\Section::make('Professional Information')
                ->schema([

                    Forms\Components\Textarea::make('professional_summary')
                        ->label('Professional Summary')
                        ->rows(5)
                        ->maxLength(5000)
                        ->columnSpanFull(),

                ]),

            // ACCOUNT INFORMATION

            Forms\Components\Section::make('Account Information')
                ->schema([

                    Forms\Components\Select::make('role')
                        ->label('Account Type')
                        ->options([
                            'admin' => 'Admin',
                            'employer' => 'Employer',
                            'jobseeker' => 'Jobseeker',
                        ])
                        ->required()
                        ->live()
                        ->native(false),

                    Forms\Components\Toggle::make('is_active')
                        ->label('Account Active')
                        ->default(true),

                    Forms\Components\TextInput::make('password')
                        ->label('Password')
                        ->password()
                        ->revealable()
                        ->required(fn (string $operation) =>
                            $operation === 'create'
                        )
                        ->minLength(8)
                        ->same('password_confirmation')
                        ->dehydrated(fn ($state) => filled($state)),

                    Forms\Components\TextInput::make('password_confirmation')
                        ->label('Confirm Password')
                        ->password()
                        ->revealable()
                        ->required(fn (string $operation) =>
                            $operation === 'create'
                        )
                        ->dehydrated(false),

                ])
                ->columns(2),

            // COMPANY INFORMATION - ONLY FOR EMPLOYER

            Forms\Components\Section::make('Company Information')
                ->description('Enter the company details associated with this employer account.')
                ->relationship('company')
                ->visible(fn (Get $get): bool =>
                    $get('role') === 'employer'
                )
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
                        ->label('Company Contact Number')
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
                        ->rows(4)
                        ->maxLength(5000)
                        ->columnSpanFull(),

                    Forms\Components\Textarea::make('address')
                        ->label('Company Address')
                        ->rows(2)
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('city')
                        ->label('Company City')
                        ->required()
                        ->maxLength(100),

                    Forms\Components\TextInput::make('province')
                        ->label('Company Province')
                        ->required()
                        ->maxLength(100),

                    Forms\Components\TextInput::make('postal_code')
                        ->label('Company Postal Code')
                        ->required()
                        ->maxLength(20),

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

                ])
                ->columns(2),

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

                Tables\Columns\ImageColumn::make('profile_photo')
                    ->label('Photo')
                    ->circular()
                    ->disk('public'),

                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                Tables\Columns\TextColumn::make('first_name')
                    ->label('First Name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('last_name')
                    ->label('Last Name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('phone')
                    ->label('Phone')
                    ->searchable(),

                Tables\Columns\TextColumn::make('role')
                    ->label('Account Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'admin' => 'danger',
                        'employer' => 'success',
                        'jobseeker' => 'info',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('company.company_name')
                    ->label('Company')
                    ->searchable()
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('company.status')
                    ->label('Company Status')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'active' => 'success',
                        'pending' => 'warning',
                        'inactive' => 'gray',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Account Status')
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Registered Date')
                    ->dateTime()
                    ->sortable(),

            ])
            ->filters([

                Tables\Filters\SelectFilter::make('role')
                    ->label('Account Type')
                    ->options([
                        'admin' => 'Admin',
                        'employer' => 'Employer',
                        'jobseeker' => 'Jobseeker',
                    ]),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Account Status'),

                Tables\Filters\SelectFilter::make('gender')
                    ->options([
                        'male' => 'Male',
                        'female' => 'Female',
                        'other' => 'Other',
                        'prefer_not_to_say' => 'Prefer not to say',
                    ]),

                Tables\Filters\SelectFilter::make('company.status')
                    ->label('Company Status')
                    ->options([
                        'pending' => 'Pending',
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                        'rejected' => 'Rejected',
                    ]),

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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'view' => Pages\ViewUser::route('/{record}'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
