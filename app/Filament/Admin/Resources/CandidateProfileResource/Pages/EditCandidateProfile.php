<?php

namespace App\Filament\Admin\Resources\CandidateProfileResource\Pages;

use App\Filament\Admin\Resources\CandidateProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCandidateProfile extends EditRecord
{
    protected static string $resource = CandidateProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
