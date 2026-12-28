<?php

namespace App\Filament\Jobseeker\Pages;

use Filament\Pages\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Illuminate\Support\Facades\Auth;
use Filament\Notifications\Notification;

class MyProfile extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';
    protected static ?string $navigationLabel = 'My Profile';
    protected static ?string $title = 'My Profile';
    protected static ?int $navigationSort = 2;

    protected static string $view = 'filament.jobseeker.pages.my-profile';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(Auth::user()->only([
            'first_name',
            'last_name',
            'name',
            'email',
            'phone',
            'gender',
            'date_of_birth',
            'city',
            'province',
            'postal_code',
            'address',
            'profile_photo',
            'professional_summary',
            'linkedin_url',
        ]));
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Personal Information')
                    ->schema([
                        Forms\Components\FileUpload::make('profile_photo')
                            ->label('Profile Photo')
                            ->image()
                            ->disk('public')
                            ->directory('profile-photos'),

                        Forms\Components\TextInput::make('first_name')
                            ->required(),

                        Forms\Components\TextInput::make('last_name'),

                        Forms\Components\TextInput::make('name')
                            ->required(),

                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->disabled(),

                        Forms\Components\TextInput::make('phone')
                            ->tel(),

                        Forms\Components\Select::make('gender')
                            ->options([
                                'male' => 'Male',
                                'female' => 'Female',
                                'other' => 'Other',
                            ]),

                        Forms\Components\DatePicker::make('date_of_birth'),
                    ])->columns(2),

                Forms\Components\Section::make('Address Information')
                    ->schema([
                        Forms\Components\Textarea::make('address')
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('city'),

                        Forms\Components\TextInput::make('province'),

                        Forms\Components\TextInput::make('postal_code'),
                    ])->columns(2),

                Forms\Components\Section::make('Professional Information')
                    ->schema([
                        Forms\Components\Textarea::make('professional_summary')
                            ->rows(5)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('linkedin_url')
                            ->url()
                            ->columnSpanFull(),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        Auth::user()->update($this->form->getState());

        Notification::make()
            ->title('Profile updated successfully!')
            ->success()
            ->send();
    }
}
