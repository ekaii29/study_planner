<?php

namespace App\Filament\Resources\StudyTasks\Pages;

use App\Filament\Resources\StudyTasks\StudyTaskResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditStudyTask extends EditRecord
{
    protected static string $resource = StudyTaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
