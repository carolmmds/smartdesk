<?php

namespace App\Filament\Resources\Clients\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ClientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required(),
                TextInput::make('phone')->required(),
                TextInput::make('email')->required(),
                TextInput::make('cpf')->required(),
                TextInput::make('cep')->required(),
                TextInput::make('address')->required(),
            ]);
    }
}
