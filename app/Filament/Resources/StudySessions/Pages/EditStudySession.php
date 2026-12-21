<?php

namespace App\Filament\Resources\StudySessions\Pages;

use App\Filament\Resources\StudySessions\StudySessionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditStudySession extends EditRecord
{
    protected static string $resource = StudySessionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
