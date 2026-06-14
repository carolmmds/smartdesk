<?php

namespace App\Filament\Resources\Tickets\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

class TicketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('client_id')
                    ->relationship('client', 'name')
                    ->searchable()
                    ->required(),
                TextInput::make('title')
                    ->required(),
                Textarea::make('description'),
                Select::make('status')
                    ->options(['open' => 'Aberto', 'in_progress' => 'Em andamento', 'closed' => 'Fechado'])
                    ->default('open'),
                Select::make('priority')
                    ->options(['low' => 'Baixa', 'medium' => 'Média', 'high' => 'Alta'])
                    ->default('medium'),
            ]);
    }
}
