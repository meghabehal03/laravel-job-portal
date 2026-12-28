<?php

namespace App\Filament\Jobseeker\Resources\ResumeResource\Pages;

use App\Filament\Jobseeker\Resources\ResumeResource;
use App\Models\Resume;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditResume extends EditRecord
{
    protected static string $resource = ResumeResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['user_id'] = Auth::id();

        if (!empty($data['file_path'])) {
            $data['original_name'] = basename($data['file_path']);
        }

        return $data;
    }

    protected function afterSave(): void
    {
        if ($this->record->is_default) {
            Resume::where('user_id', Auth::id())
                ->whereKeyNot($this->record->id)
                ->update(['is_default' => false]);
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
