<?php

namespace App\Filament\Widgets;

use App\Models\Pokemons;
use Filament\Widgets\ChartWidget;

class NumberOfPokemonFromGameWidget extends ChartWidget
{
    protected ?string $heading = 'Number Of Pokemon From Game';

    protected function getData(): array
    {

        return [
            'datasets' => [
                [
                    'label' => 'Anzahl von Pokemon in einem Game',
                    'data' => Pokemons::getNumberOfPokemonInGame(),
                    'backgroundColor' => [
                        '#ff0000',      //  Rot/Blau/Gelb
                        '#ffd700',      //  Gold/Silber/Kristall
                        '#E0115F',      //  Rubin/Saphir/Smaragd
                        '#B9F2FF',      //  Diamant/Perl/Platin
                        '#000000',      //  Schwarz/Weiß
                        '#00449b',      //  X/Y
                        '#ffb500',      //  Sonne/Mond
                        '#0e95ff',      //  Schwert/Schild
                        '#a1232b',      //  Karmesin/Purpur

                    ],
                ],

            ],
            'labels' => [
                'Rot/Blau/Gelb',
                'Gold/Silber/Kristall',
                'Rubin/Saphir/Smaragd',
                'Diamant/Perl/Platin',
                'Schwarz/Weiß',
                'X/Y',
                'Sonne/Mond',
                'Schwert/Schild',
                'Karmesin/Purpur'
            ],
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
