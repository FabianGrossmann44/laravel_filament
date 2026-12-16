<?php

namespace App\Filament\Resources\Pokemons\Schemas;

use App\Http\Enums\PokemonType;
use Dom\Text;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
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
                Radio::make('type_1')->columnSpanFull()                               // Erstellt Radio Buttons
                    ->columns([
                        'sm' => 10
                    ])
                    ->options(PokemonType::class)
                    ->required(),
                Radio::make('type_2')->columnSpanFull()                               // Erstellt Radio Buttons
                    ->columns([
                        'sm' => 10
                    ])
                    ->options(PokemonType::class)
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
