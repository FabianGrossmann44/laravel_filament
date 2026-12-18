<?php

namespace Database\Seeders;

use App\Http\Enums\PokemonEvolution;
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


        for ($i = 1; $i <= 10; $i++) {

            $pokemon = Http::get("https://pokeapi.co/api/v2/pokemon/{$i}")->throw()->json();
            $species = Http::get("https://pokeapi.co/api/v2/pokemon-species/{$i}")->throw()->json();

            Pokemons::create([
                'poke_id' => $i,
                'sprite' => 'test',
                'name' => $pokemon['name'],
                'type_1' => PokemonType::GRASS,
                'type_2' => PokemonType::NO,
                'evolution' => PokemonEvolution::BASE,
                'first_appearance' => PokemonGenerations::GEN_1,

            ]);
        };
    }
}
