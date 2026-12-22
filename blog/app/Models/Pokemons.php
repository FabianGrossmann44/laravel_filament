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

    protected $fillable = ['poke_id', 'parent_id', 'sprite', 'sprite_shiny', 'name', 'type_1', 'type_2', 'evolution', 'first_appearance']; //Mass-Assignable daten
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

        if (count($evolutionChain['chain']['evolves_to']) == 0) {
            return '-';
        }

        //
        //  Zuerst gucken, ob es die Erst-Entwicklung ist, in dem man guckt ob es das Basis-Pokemon ist
        //
        elseif ($evolutionChain['chain']['species']['name'] == $species['name']) {
            return $evolutionChain['chain']['evolves_to'][0]['species']['name'];
        }

        //
        // Abfrage ob es die Erst-Entwickling ist, wenn ja, durchsuche ob es noch eine Zweit-Entwicklung gibt,
        // wenn ja, return die Zweit-Entwickling
        //
        foreach ($evolutionChain['chain']['evolves_to'] as $next_evolution) {
            if ($next_evolution['species']['name'] == $species['name']) {
                return isset($next_evolution['evolves_to'][0]['species']['name']) ? $next_evolution['evolves_to'][0]['species']['name'] : '-';
            }
        }

        //
        //  Wenn nichts zutrifft, gebe '-' zurück als string
        //
        return '-';
    }

    //
    // Zählt für jeden PokemonType, wie viele Pokemon ihn als type_1 oder type_2 haben.
    // Die Anzahlen kommen in der Reihenfolge der Enum-Cases zurück (passend zu den Labels im Chart).
    //

    public static function getPokemonNumberOfAllTypes()
    {
        $result = [];

        foreach (PokemonType::cases() as $type) {
            $result[] = Pokemons::where('type_1', $type)->count() + Pokemons::where('type_2', $type)->count();
        }
        return $result;
    }

    public static function getPokemonNumberOfTypesOne()
    {
        $result = [];

        foreach (PokemonType::cases() as $type) {
            $result[] = Pokemons::where('type_1', $type)->count();
        }
        return $result;
    }

    public static function getPokemonNumberOfTypesTwo()
    {
        $result = [];

        foreach (PokemonType::cases() as $type) {
            $result[] = Pokemons::where('type_2', $type)->count();
        }
        return $result;
    }

    //
    // Zählt für jeden PokemonGeneration, wie viele Pokemon in der Generation sind.
    // Die Anzahlen kommen in der Reihenfolge der Enum-Cases zurück (passend zu den Labels im Chart).
    //
    public static function getNumberOfPokemonInGame()
    {
        $result = [];

        foreach (PokemonGenerations::cases() as $generation) {
            $result[] = Pokemons::where('first_appearance', $generation)->count();
        }
        return $result;
    }
}
