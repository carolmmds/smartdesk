<?php

namespace App\Filament\Resources\Tickets\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Forms\Components\Hidden;


class AttachmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'attachments';
    protected static ?string $title = 'Anexos';
    protected static ?string $modelLabel = 'anexo';
    protected static ?string $pluralModelLabel = 'anexos';

    public function form(Schema $schema): Schema
    {

        return $schema
        ->components([
            Hidden::make('filename'),

            FileUpload::make('filepath')
                ->acceptedFileTypes([
                    'application/pdf',
                    'image/png',
                    'image/jpeg',
                ])
                ->maxSize(5120)
                ->label('Arquivo')
                ->disk('public')
                ->directory('tickets')
                ->preserveFilenames()
                ->required()
                ->afterStateUpdated(function ($state, Set $set) {
                    $set('filename', basename($state));
                }),
        ]);

    }

    public function table(Table $table): Table
{
    return $table
        ->heading('Anexos do Ticket')
        ->headerActions([
            CreateAction::make()
                ->label('Novo anexo'),
        ])
        ->columns([
            TextColumn::make('filename')
                ->label('Arquivo')
                ->url(fn ($record) => asset('storage/' . $record->filepath))
                ->openUrlInNewTab()
                ->wrap(),

            TextColumn::make('created_at')
                ->label('Data')
                ->dateTime('d/m/Y H:i'),
        ]);
    }
}
