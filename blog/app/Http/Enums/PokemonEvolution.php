<?php

namespace App\Http\Enums;

use Filament\Support\Contracts\HasLabel;

enum PokemonEvolution: string implements HasLabel
{
    case BASE = 'basis';
    case FIRST = 'erste';
    case SECOND = 'zweite';

    public function getLabel(): string
    {
        return match ($this) {
            self::BASE =>  'Basis',
            self::FIRST => 'Erste',
            self::SECOND => 'Zweite',
        };
    }
}
