<?php

namespace App\Filament\Resources\Pokemons\Pages;

use App\Filament\Resources\Pokemons\PokemonsResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPokemons extends ListRecords
{
    protected static string $resource = PokemonsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
