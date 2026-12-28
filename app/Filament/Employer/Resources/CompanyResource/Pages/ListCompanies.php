<?php

namespace App\Filament\Employer\Resources\CompanyResource\Pages;

use App\Filament\Employer\Resources\CompanyResource;
use App\Models\Company;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;

class ListCompanies extends ListRecords
{
    protected static string $resource = CompanyResource::class;

    public function mount(): void
    {
        parent::mount();

        $company = Company::where('user_id', Auth::id())->first();

        if ($company) {
            $this->redirect(
                CompanyResource::getUrl('edit', ['record' => $company])
            );
        } else {
            $this->redirect(CompanyResource::getUrl('create'));
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->visible(fn () => ! Company::where('user_id', Auth::id())->exists()),
        ];
    }
}
