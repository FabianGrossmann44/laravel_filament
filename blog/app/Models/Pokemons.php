<?php

namespace App\Models;

use App\Http\Enums\PokemonGenerations;
use App\Http\Enums\PokemonType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;

class Pokemons extends Model
{
    use HasFactory;

    protected $fillable = ['poke_id', 'parent_id', 'sprite', 'name', 'type_1', 'type_2', 'evolution', 'first_appearance']; //Mass-Assignable daten
    // protected $fillable = ['*'];
    //
    protected function casts(): array
    {
        return [
            'type_1'           => PokemonType::class,
            'type_2'           => PokemonType::class,
            'first_appearance' => PokemonGenerations::class,
        ];
    }

    public static function getNextEvolution(int $id)
    {
        $species = Http::get("https://pokeapi.co/api/v2/pokemon-species/{$id}")->throw()->json();
        $evolutionChain = Http::get($species['evolution_chain']['url'])->throw()->json();

        if ($evolutionChain['chain']['species']['name'] == $species['name']) {
            return $evolutionChain['chain']['evolves_to'][0]['species']['name'];
        }
        foreach ($evolutionChain['chain']['evolves_to'] as $next_evolution) {
            if ($next_evolution['species']['name'] == $species['name']) {
                return isset($next_evolution['evolves_to'][0]['species']['name']) ? $next_evolution['evolves_to'][0]['species']['name'] : null;
            }
        }
        return '-';
    }
}
