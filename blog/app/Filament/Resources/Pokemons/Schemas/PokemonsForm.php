<?php

namespace App\Filament\Resources\Pokemons\Schemas;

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
                        'sm' => 3
                    ])
                    ->options([
                        'Pflanze' => 'Pflanze',
                        'Wasser' => 'Wasser',
                        'Feuer' => 'Feuer',
                        'Elektro' => 'Elektro',
                        'Normal' => 'Normal',
                        'Käfer' => 'Käfer',
                        'Flug' => 'Flug',
                        'Gestein' => 'Gestein',
                        'Boden' => 'Boden',
                        'Stahl' => 'Stahl',
                        'Gift' => 'Gift',
                        'Kampf' => 'Kampf',
                        'Psycho' => 'Psycho',
                        'Geist' => 'Geist',
                        'Unlicht' => 'Unlicht',
                        'Eis' => 'Eis',
                        'Fee' => 'Fee',
                        'Drache' => 'Drache',
                        '-' => '-'
                    ])
                    ->required(),
                Radio::make('type_2')->columnSpanFull()                               // Erstellt Radio Buttons
                    ->columns([
                        'sm' => 3
                    ])
                    ->options([
                        'Pflanze' => 'Pflanze',
                        'Wasser' => 'Wasser',
                        'Feuer' => 'Feuer',
                        'Elektro' => 'Elektro',
                        'Normal' => 'Normal',
                        'Käfer' => 'Käfer',
                        'Flug' => 'Flug',
                        'Gestein' => 'Gestein',
                        'Boden' => 'Boden',
                        'Stahl' => 'Stahl',
                        'Gift' => 'Gift',
                        'Kampf' => 'Kampf',
                        'Psycho' => 'Psycho',
                        'Geist' => 'Geist',
                        'Unlicht' => 'Unlicht',
                        'Eis' => 'Eis',
                        'Fee' => 'Fee',
                        'Drache' => 'Drache'
                    ])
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
