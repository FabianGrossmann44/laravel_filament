<?php

namespace App\Filament\Resources\Pokemons\Pages;

use App\Filament\Resources\Pokemons\PokemonsResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPokemons extends EditRecord
{
    protected static string $resource = PokemonsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
