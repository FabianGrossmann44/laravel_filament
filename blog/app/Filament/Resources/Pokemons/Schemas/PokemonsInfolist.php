<?php

namespace App\Filament\Resources\Pokemons\Schemas;

use App\Http\Enums\PokemonType;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;

class PokemonsInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Flex::make([                    // Lässt Grid:: und Section:: zu
                    Section::make([
                        Grid::make(2)->schema([ //  Erstellt eine Row (anzahl wird bestimmt im make(x))
                            Section::make([     // Setzt mehrere Parameter in einem div zusammen
                                ImageEntry::make('sprite'),
                            ]),
                            Section::make([
                                ImageEntry::make('sprite_shiny'),
                            ]),
                        ]),
                        Section::make([
                            TextEntry::make('name'),
                        ]),
                        Section::make([
                            Grid::make(2)->schema([
                                TextEntry::make('type_1')
                                    ->badge(PokemonType::class),
                                TextEntry::make('type_2')
                                    ->badge(PokemonType::class),
                            ]),
                        ]),
                        Section::make([
                            Grid::make(2)->schema([
                                TextEntry::make('evolution'),
                                TextEntry::make('first_appearance'),
                            ]),
                        ]),
                    ])
                ])->grow(false),
            ]);
    }
}
