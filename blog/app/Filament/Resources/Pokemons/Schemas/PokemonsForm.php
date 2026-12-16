<?php

namespace App\Filament\Resources\Pokemons\Schemas;

use Dom\Text;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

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
                Select::make('evolution')
                    ->options([
                        'Basis' => 'Basis',
                        'Erste' => 'Erste',
                        'Zweite' => 'Zweite',
                    ])
                    ->required(),
                TextInput::make('first_appearance')
                    ->required(),
            ]);
    }
}
