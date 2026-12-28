<?php

namespace App\Filament\Admin\Resources\SavedJobResource\Pages;

use App\Filament\Admin\Resources\SavedJobResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSavedJobs extends ListRecords
{
    protected static string $resource = SavedJobResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
