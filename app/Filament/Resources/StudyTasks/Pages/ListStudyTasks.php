<?php

namespace App\Filament\Resources\StudyTasks\Pages;

use App\Filament\Resources\StudyTasks\StudyTaskResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStudyTasks extends ListRecords
{
    protected static string $resource = StudyTaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
