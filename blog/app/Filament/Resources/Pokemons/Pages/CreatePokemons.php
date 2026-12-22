<?php

namespace App\Filament\Resources\Pokemons\Pages;

use App\Filament\Resources\Pokemons\PokemonsResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePokemons extends CreateRecord
{
    protected static string $resource = PokemonsResource::class;
}
