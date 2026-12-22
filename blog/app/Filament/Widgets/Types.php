<?php

namespace App\Filament\Widgets;

use App\Http\Enums\PokemonType;
use Filament\Widgets\ChartWidget;
use App\Models\Pokemons;

class Types extends ChartWidget
{
    protected ?string $heading = 'Types';

    protected function getData(): array
    {

        return [
            'datasets' => [
                [

                    'label' => 'Anzahl von Types an Pokemon',

                    'data' => Pokemons::getPokemonNumberOfType(),
                ],
            ],
            'labels' => [
                'Pflanze',
                'Feuer',
                'Wasser',
                'Elektro',
                'Normal',
                'Käfer',
                'Flug',
                'Gestein',
                'Boden',
                'Stahl',
                'Gift',
                'Kampf',
                'Psycho',
                'Geist',
                'Unlicht',
                'Eis',
                'Fee',
                'Drache'
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
