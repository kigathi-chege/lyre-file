<?php

namespace Lyre\File\Filament\Resources\FileResource\Pages;

use Lyre\File\Filament\Resources\FileResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Forms\Components\RichEditor;

class EditFile extends EditRecord
{
    protected static string $resource = FileResource::class;

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->maxLength(255)
                    ->columnSpanFull(),
                RichEditor::make('description')
                    ->columnSpanFull(),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->action(function ($record, $action) {

                    $record->attachments()->delete();

                    $result = $action->process(static fn(Model $record) => $record->delete());

                    if (! $result) {
                        $action->failure();

                        return;
                    }

                    unlink(storage_path('app/private/' . $record->path));
                    unlink(storage_path('app/private/' . $record->path_sm));
                    unlink(storage_path('app/private/' . $record->path_md));
                    unlink(storage_path('app/private/' . $record->path_lg));

                    $action->success();
                }),
        ];
    }
}
