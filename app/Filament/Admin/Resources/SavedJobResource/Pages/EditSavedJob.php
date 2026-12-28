<?php

namespace App\Filament\Admin\Resources\SavedJobResource\Pages;

use App\Filament\Admin\Resources\SavedJobResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSavedJob extends EditRecord
{
    protected static string $resource = SavedJobResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
