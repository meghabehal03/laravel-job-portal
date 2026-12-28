<?php

namespace App\Filament\Employer\Resources\JobResource\Pages;

use App\Filament\Employer\Resources\JobResource;
use App\Models\Company;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateJob extends CreateRecord
{
    protected static string $resource = JobResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $company = Company::where('user_id', Auth::id())->firstOrFail();

        $data['company_id'] = $company->id;
        $data['employer_name'] = $company->company_name;
        $data['status'] = 'pending';
        $data['views'] = 0;
        $data['posted_at'] = now()->toDateString();

        return $data;
    }
}