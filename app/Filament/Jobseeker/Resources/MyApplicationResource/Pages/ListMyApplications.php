<?php

namespace App\Filament\Jobseeker\Resources\MyApplicationResource\Pages;

use App\Filament\Jobseeker\Resources\MyApplicationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMyApplications extends ListRecords
{
    protected static string $resource = MyApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
