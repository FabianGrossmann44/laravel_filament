<?php

namespace Database\Seeders;

use App\Http\Enums\PokemonEvolution;
use App\Http\Enums\PokemonGenerations;
use App\Http\Enums\PokemonType;
use App\Models\Pokemons;
use Illuminate\Database\Seeder;

class PokemonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pokemons::create([
            'poke_id' => 1,
            'sprite' => 'test',
            'name' => 'test',
            'type_1' => PokemonType::GRASS,
            'type_2' => PokemonType::NO,
            'evolution' => PokemonEvolution::BASE,
            'first_appearance' => PokemonGenerations::GEN_1,
        ]);
    }
}
