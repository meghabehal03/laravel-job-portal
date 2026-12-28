<?php

namespace App\Filament\Jobseeker\Resources\ResumeResource\Pages;

use App\Filament\Jobseeker\Resources\ResumeResource;
use App\Models\Resume;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateResume extends CreateRecord
{
    protected static string $resource = ResumeResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = Auth::id();
        $data['original_name'] = basename($data['file_path']);

        return $data;
    }

    protected function afterCreate(): void
    {
        if ($this->record->is_default) {
            Resume::where('user_id', Auth::id())
                ->whereKeyNot($this->record->id)
                ->update(['is_default' => false]);
        }
    }
}
