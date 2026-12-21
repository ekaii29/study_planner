<?php

namespace App\Filament\Resources\StudySessions;

use App\Filament\Resources\StudySessions\Pages\CreateStudySession;
use App\Filament\Resources\StudySessions\Pages\EditStudySession;
use App\Filament\Resources\StudySessions\Pages\ListStudySessions;
use App\Models\StudySession;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;

class StudySessionResource extends Resource
{
    protected static ?string $model = StudySession::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'session_date';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('study_task_id')
                ->relationship('studyTask', 'title')
                ->searchable()
                ->preload()
                ->required(),
            DatePicker::make('session_date')->required()->default(now()),
            TimePicker::make('start_time'),
            TextInput::make('duration_minutes')->numeric()->required()->minValue(5)->default(30),
            Select::make('focus_level')
                ->options([1 => '1', 2 => '2', 3 => '3', 4 => '4', 5 => '5'])
                ->default(3),
            Toggle::make('is_completed')->default(false),
            Textarea::make('notes')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('studyTask.title')->searchable()->sortable(),
                TextColumn::make('studyTask.subject.name')->searchable()->sortable(),
                TextColumn::make('session_date')->date()->sortable(),
                TextColumn::make('start_time')->time('h:i A')->sortable(),
                TextColumn::make('duration_minutes')->label('Duration (minutes)')->numeric()->sortable(),
                TextColumn::make('focus_level')->badge()->sortable(),
                IconColumn::make('is_completed')->boolean(),
            ])
            ->filters([
                TernaryFilter::make('is_completed'),
            ])
            ->defaultSort('session_date', 'desc')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStudySessions::route('/'),
            'create' => CreateStudySession::route('/create'),
            'edit' => EditStudySession::route('/{record}/edit'),
        ];
    }
}
