<?php

namespace App\Filament\Admin\Resources\JobTypeResource\Pages;

use App\Filament\Admin\Resources\JobTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateJobType extends CreateRecord
{
    protected static string $resource = JobTypeResource::class;
}
