<?php

namespace Database\Seeders;

use App\Models\Pokemons;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PokemonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pokemons::factory()->create([
            'poke_id' => '',
            'sprite' => '',
            'name' => ,
            'type_1' =>
            'type_2'=>,
            'evolution' =>,
            'first_appearance' =>,
        ]);
    }
}
