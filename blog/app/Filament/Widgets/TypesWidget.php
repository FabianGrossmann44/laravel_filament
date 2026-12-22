<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Pokemons;

class TypesWidget extends ChartWidget
{
    protected ?string $heading = 'Types';

    protected function getData(): array
    {

        return [
            'datasets' => [
                [
                    'label' => 'Anzahl von allen Types an Pokemon',
                    'data' => Pokemons::getPokemonNumberOfAllTypes(),
                    'backgroundColor' => [
                        '#14b51e',      //  Pflanze
                        '#fb542b',      //  Feuer
                        '#0945e7',      //  Wasser
                        '#e2e723',      //  Elektro
                        '#bdbdbd',      //  Normal
                        '#8ad04c',      //  Käfer
                        '#23cfee',      //  Flug
                        '#ad9359',      //  Gestein
                        '#431e07',      //  Boden
                        '#628e9e',      //  Stahl
                        '#9833d0',      //  Gift
                        '#ed7f0a',      //  Kampf
                        '#ed0aad',      //  Psycho
                        '#66135f',      //  Geist
                        '#3b2a20',      //  Unlicht
                        '#06c4ff',      //  Eise
                        '#e787d8',      //  Fee
                        '#010369'       //  Drache
                    ],
                ],
                [
                    'label' => 'Anzahl von allen Type 1',
                    'data' => Pokemons::getPokemonNumberOfTypesOne(),
                    'hidden' => true,
                    'backgroundColor' => [
                        '#14b51e',      //  Pflanze
                        '#fb542b',      //  Feuer
                        '#0945e7',      //  Wasser
                        '#e2e723',      //  Elektro
                        '#bdbdbd',      //  Normal
                        '#8ad04c',      //  Käfer
                        '#23cfee',      //  Flug
                        '#ad9359',      //  Gestein
                        '#431e07',      //  Boden
                        '#628e9e',      //  Stahl
                        '#9833d0',      //  Gift
                        '#ed7f0a',      //  Kampf
                        '#ed0aad',      //  Psycho
                        '#66135f',      //  Geist
                        '#3b2a20',      //  Unlicht
                        '#06c4ff',      //  Eise
                        '#e787d8',      //  Fee
                        '#010369'       //  Drache
                    ],
                ],
                [
                    'label' => 'Anzahl von allen Type 1',
                    'data' => Pokemons::getPokemonNumberOfTypesTwo(),
                    'hidden' => true,
                    'backgroundColor' => [
                        '#14b51e',      //  Pflanze
                        '#fb542b',      //  Feuer
                        '#0945e7',      //  Wasser
                        '#e2e723',      //  Elektro
                        '#bdbdbd',      //  Normal
                        '#8ad04c',      //  Käfer
                        '#23cfee',      //  Flug
                        '#ad9359',      //  Gestein
                        '#431e07',      //  Boden
                        '#628e9e',      //  Stahl
                        '#9833d0',      //  Gift
                        '#ed7f0a',      //  Kampf
                        '#ed0aad',      //  Psycho
                        '#66135f',      //  Geist
                        '#3b2a20',      //  Unlicht
                        '#06c4ff',      //  Eise
                        '#e787d8',      //  Fee
                        '#010369'       //  Drache
                    ],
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

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'max' => 160,
                ],
            ],
        ];
    }
}
