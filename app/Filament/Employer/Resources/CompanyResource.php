<?php

namespace App\Filament\Employer\Resources;

use App\Filament\Employer\Resources\CompanyResource\Pages;
use App\Models\Company;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class CompanyResource extends Resource
{
    protected static ?string $model = Company::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';

    protected static ?string $navigationLabel = 'Company Detail';

    protected static ?string $modelLabel = 'Company Detail';

    protected static ?string $pluralModelLabel = 'Company Details';

    protected static ?string $navigationGroup = 'Employer';

    protected static ?int $navigationSort = 3;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('user_id', Auth::id());
    }

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Company Information')
                ->description('Manage your company profile information.')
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
                        ->required(),

                    Forms\Components\TextInput::make('website')
                        ->label('Website')
                        ->url()
                        ->maxLength(255),

                    Forms\Components\FileUpload::make('logo')
                        ->label('Company Logo')
                        ->image()
                        ->disk('public')
                        ->directory('company-logos')
                        ->imageEditor()
                        ->imagePreviewHeight('150')
                        ->maxSize(2048),

                    Forms\Components\Textarea::make('description')
                        ->label('Company Description')
                        ->rows(4)
                        ->columnSpanFull(),

                    Forms\Components\Textarea::make('address')
                        ->label('Address')
                        ->rows(2)
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('city')
                        ->label('City')
                        ->required(),

                    Forms\Components\TextInput::make('province')
                        ->label('Province')
                        ->required(),

                    Forms\Components\TextInput::make('postal_code')
                        ->label('Postal Code')
                        ->required(),

                ])->columns(2),

            Forms\Components\Section::make('Membership Information')
                ->description('Your membership and account information.')
                ->schema([

                    Forms\Components\TextInput::make('membership_plan')
                        ->label('Membership Plan')
                        ->disabled()
                        ->dehydrated(false),

                    Forms\Components\TextInput::make('job_posts_limit')
                        ->label('Total Job Posts')
                        ->numeric()
                        ->disabled()
                        ->dehydrated(false),

                    Forms\Components\TextInput::make('job_posts_remaining')
                        ->label('Job Posts Remaining')
                        ->numeric()
                        ->disabled()
                        ->dehydrated(false),

                    Forms\Components\TextInput::make('status')
                        ->label('Account Status')
                        ->disabled()
                        ->dehydrated(false),

                ])->columns(2),

        ]);
    }

    public static function canCreate(): bool
    {
        return Auth::check()
            && ! Company::where('user_id', Auth::id())->exists();
    }

    public static function canEdit($record): bool
    {
        return Auth::check()
            && (int) $record->user_id === (int) Auth::id();
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCompanies::route('/'),
            'create' => Pages\CreateCompany::route('/create'),
            'edit' => Pages\EditCompany::route('/{record}/edit'),
        ];
    }
}
