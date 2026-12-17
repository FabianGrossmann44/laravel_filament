<?php

namespace App\Models;

use App\Http\Enums\PokemonEvolution;
use App\Http\Enums\PokemonGenerations;
use App\Http\Enums\PokemonType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pokemons extends Model
{
    use HasFactory;

    protected $fillable = ['poke_id', 'sprite', 'name', 'type_1', 'type_2', 'evolution', 'first_appearance']; //Mass-Assignable daten
    // protected $fillable = ['*'];
    //
    protected function casts(): array
    {
        return [
            'type_1'           => PokemonType::class,
            'type_2'           => PokemonType::class,
            'evolution'        => PokemonEvolution::class,
            'first_appearance' => PokemonGenerations::class,
        ];
    }
}
