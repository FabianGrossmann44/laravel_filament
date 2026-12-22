<?php

namespace App\Filament\Resources\Pokemons\Pages;

use App\Filament\Resources\Pokemons\PokemonsResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPokemons extends ViewRecord
{
    protected static string $resource = PokemonsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
