<?php

namespace App\Http\Enums;

use Filament\Support\Contracts\HasLabel;

enum PokemonGenerations: string implements HasLabel
{
    case GEN_1 = 'generation_1';
    case GEN_2 = 'generation_2';
    case GEN_3 = 'generation_3';
    case GEN_4 = 'generation_4';
    case GEN_5 = 'generation_5';
    case GEN_6 = 'generation_6';
    case GEN_7 = 'generation_7';
    case GEN_8 = 'generation_8';
    case GEN_9 = 'generation_9';

    public function getLabel(): string
    {
        return match ($this) {
            self::GEN_1 => 'Rot/Blau/Gelb',
            self::GEN_2 => 'Gold/Silber/Kristall',
            self::GEN_3 => 'Rubin/Saphir/Smaragd',
            self::GEN_4 => 'Diamant/Perl/Platin',
            self::GEN_5 => 'Schwarz/Weiß',
            self::GEN_6 => 'X/Y',
            self::GEN_7 => 'Sonne/Mond',
            self::GEN_8 => 'Schwert/Schild',
            self::GEN_9 => 'Karmesin/Purpur'
        };
    }
}
