<?php

namespace App\Filament\Resources\Tickets\RelationManagers;

use App\Filament\Resources\Tickets\TicketResource;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Textarea;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CommentsRelationManager extends RelationManager
{
    protected static string $relationship = 'comments';
    protected static ?string $title = 'Comentários';
    protected static ?string $modelLabel = 'comentário';
    protected static ?string $pluralModelLabel = 'comentários';


    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('message')
                    ->label('Comentário')
                    ->rows(4)
                    ->required()
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
        ->heading('Histórico de Comentários')
        ->headerActions([
            CreateAction::make()
                ->label('Novo comentário'),
        ])
        ->columns([
            TextColumn::make('message')
                ->label('Comentário')
                ->wrap(),

            TextColumn::make('created_at')
                ->label('Data')
                ->dateTime('d/m/Y H:i'),
        ]);
    }
}
