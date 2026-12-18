<?php

namespace App\Http\Enums;

use Filament\Support\Contracts\HasLabel;

enum PokemonGenerations: string implements HasLabel
{
    case GEN_1 = 'red';
    case GEN_2 = 'gold';
    case GEN_3 = 'ruby';
    case GEN_4 = 'diamond';
    case GEN_5 = 'black';
    case GEN_6 = 'x';
    case GEN_7 = 'sun';
    case GEN_8 = 'sword';
    case GEN_9 = 'scarlet';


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
