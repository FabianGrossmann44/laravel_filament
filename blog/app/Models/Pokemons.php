<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pokemons extends Model
{
    protected $fillable = ['poke_id', 'sprite', 'name', 'type_1', 'type_2', 'evolution', 'first_appearance']; // sagt, welche Daten geupdated werden dürfen
}
