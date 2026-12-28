<?php

namespace App\Filament\Employer\Resources\JobResource\Pages;

use App\Filament\Employer\Resources\JobResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateJob extends CreateRecord
{
    protected static string $resource = JobResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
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
}