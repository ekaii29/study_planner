<?php

namespace App\Filament\Resources\StudyTasks;

use App\Filament\Resources\StudyTasks\Pages\CreateStudyTask;
use App\Filament\Resources\StudyTasks\Pages\EditStudyTask;
use App\Filament\Resources\StudyTasks\Pages\ListStudyTasks;
use App\Models\StudyTask;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

class StudyTaskResource extends Resource
{
    protected static ?string $model = StudyTask::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('subject_id')
                ->relationship('subject', 'name')
                ->searchable()
                ->preload()
                ->required(),
            TextInput::make('title')->required()->maxLength(255),
            Textarea::make('description')->columnSpanFull(),
            DatePicker::make('due_date')->native(false),
            Radio::make('priority')
                ->options(['low' => 'Low', 'medium' => 'Medium', 'high' => 'High'])
                ->inline()
                ->default('medium'),
            Select::make('status')
                ->options(['todo' => 'Todo', 'in_progress' => 'In progress', 'done' => 'Done'])
                ->default('todo'),
            TagsInput::make('tags')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->sortable()->limit(40),
                TextColumn::make('subject.name')->searchable()->sortable(),
                TextColumn::make('due_date')->date()->sortable(),
                TextColumn::make('priority')
                    ->badge()
                    ->sortable()
                    ->color(fn (string $state): string => match ($state) {
                        'high' => 'danger',
                        'medium' => 'warning',
                        'low' => 'gray',
                        default => 'gray',
                    }),
                TextColumn::make('status')
                    ->badge()
                    ->sortable()
                    ->color(fn (string $state): string => match ($state) {
                        'done' => 'success',
                        'in_progress' => 'info',
                        'todo' => 'gray',
                        default => 'gray',
                    }),
                TextColumn::make('study_sessions_count')->counts('studySessions')->sortable(),
            ])
            ->filters([
                SelectFilter::make('subject')->relationship('subject', 'name'),
                SelectFilter::make('status')
                    ->options(['todo' => 'Todo', 'in_progress' => 'In progress', 'done' => 'Done']),
            ])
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
            'index' => ListStudyTasks::route('/'),
            'create' => CreateStudyTask::route('/create'),
            'edit' => EditStudyTask::route('/{record}/edit'),
        ];
    }
}
