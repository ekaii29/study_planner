<?php

namespace App\Filament\Resources\StudySessions\Pages;

use App\Filament\Resources\StudySessions\StudySessionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStudySessions extends ListRecords
{
    protected static string $resource = StudySessionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
