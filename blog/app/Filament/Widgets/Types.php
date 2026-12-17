<?php

namespace App\Filament\Widgets;

use App\Http\Enums\PokemonType;
use Filament\Widgets\ChartWidget;

class Types extends ChartWidget
{
    protected ?string $heading = 'Types';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [

                    'label' => 'Anzahl von Types an Pokemon',

                    'data' => [count(PokemonType::cases())],
                ],
            ],
            'labels' => ['Normal'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
