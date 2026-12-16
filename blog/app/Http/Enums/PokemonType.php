<?php

namespace App\Http\Enums;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum PokemonType: string implements HasLabel
{
    case GRASS = 'pflanze';
    case FIRE = 'feuer';
    case WATER = 'wasser';
    case ELECTRIC = 'elektro';
    case NORMAL = 'normal';
    case BUG = 'käfer';
    case FLYING = 'flug';
    case ROCK = 'gestein';
    case GROUND = 'boden';
    case STEEL = 'stahl';
    case POISON = 'gift';
    case FIGHTING = 'kampf';
    case PSYCHIC = 'psycho';
    case GHOST = 'geist';
    case DARK = 'unlicht';
    case ICE = 'eis';
    case FAIRY = 'fee';
    case DRAGON = 'drache';
    case NO = '-';

    public function getLabel(): string | Htmlable | null
    {
        return match ($this) {
            self::GRASS => 'Pflanze',
            self::FIRE => 'Feuer',
            self::WATER => 'Wasser',
            self::ELECTRIC => 'Elektro',
            self::NORMAL => 'Normal',
            self::BUG => 'Käfer',
            self::FLYING => 'Flug',
            self::ROCK => 'Gestein',
            self::GROUND => 'Boden',
            self::STEEL => 'Stahl',
            self::POISON => 'Gift',
            self::FIGHTING => 'Kampf',
            self::PSYCHIC => 'Psycho',
            self::GHOST => 'Geist',
            self::DARK => 'Unlicht',
            self::ICE => 'Eis',
            self::FAIRY => 'Fee',
            self::DRAGON => 'Drache',
            self::NO => '-',
        };
    }
}
