<?php

namespace Database\Seeders;

use App\Http\Enums\PokemonGenerations;
use App\Http\Enums\PokemonType;
use App\Models\Pokemons;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;


class PokemonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // Schleife zum erstellen der Anzahl an Pokemon
        //
        for ($id = 1; $id <= 100; $id++) {

            //
            //  Daten holen der Pokemon aus der API
            //

            $pokemon = Http::get("https://pokeapi.co/api/v2/pokemon/{$id}")->throw()->json();
            $species = Http::get("https://pokeapi.co/api/v2/pokemon-species/{$id}")->throw()->json();
            $evolution = Http::get("https://pokeapi.co/api/v2/pokemon-evolution-chain/{$id}")->throw()->json();

            //
            // Kreiren der Pokemon, anhand der Arrays der API
            //

            Pokemons::create([
                'poke_id' => $pokemon['id'],
                'sprite' => $pokemon['sprites']['other']['home']['front_default'],
                //
                // ucfirst setzt den ersten Buchstaben Groß
                //
                'name' => ucfirst($pokemon['name']),
                'type_1' => PokemonType::from($pokemon['types'][0]['type']['name']),
                'type_2' => isset($pokemon['types'][1]) ? PokemonType::from($pokemon['types'][1]['type']['name']) : PokemonType::NO,
                'evolution' => isset($species['evolves_from_species']) ? ucfirst($species['evolves_from_species']['name']) : '-',
                'first_appearance' => PokemonGenerations::from($pokemon['game_indices'][0]['version']['name']),
            ]);
        };
    }
}
