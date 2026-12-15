<?php

namespace App\Filament\Resources\Pokemons\Schemas;

use Dom\Text;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;

class PokemonsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('sprite')->columnSpanFull(),
                TextInput::make('poke_id')
                    ->required()
                    ->numeric(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('type_1')
                    ->required(),
                TextInput::make('type_2')
                    ->required(),
                TextInput::make('evolution')
                    ->required(),
                TextInput::make('first_appearance')
                    ->required(),
            ]);
    }
}
