<?php

namespace App\Http\Enums;

use Filament\Support\Contracts\HasDescription;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

enum PokemonType: string implements HasLabel, HasDescription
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

    public function getLabel(): string
    {
        return match ($this) {
            self::GRASS =>  'Pflanze',
            self::FIRE => 'Feuer ',
            self::WATER => 'Wasser',
            self::ELECTRIC =>  'Elektro',
            self::NORMAL => 'Normal ',
            self::BUG => 'Käfer',
            self::FLYING => 'Flug',
            self::ROCK =>  'Gestein',
            self::GROUND => 'Boden',
            self::STEEL => 'Stahl',
            self::POISON => 'Gift',
            self::FIGHTING => 'Kampf',
            self::PSYCHIC => 'Psycho',
            self::GHOST => 'Geist',
            self::DARK =>  'Unlicht',
            self::ICE => 'Eis',
            self::FAIRY => 'Fee',
            self::DRAGON => 'Drache',
            self::NO => 'Kein',
        };
    }

    public function getDescription(): Htmlable | null
    {
        if ($this == self::NO) {
            return null;
        }
        return new HtmlString('<img src="' . $this->getAsset() . '"alt="' . $this->getLabel() . '" class="h-8">');
    }

    private function getAsset(): string
    {
        return match ($this) {
            self::GRASS => asset('images/types/grass_type.png'),
            self::FIRE =>   asset('images/types/fire_type.png'),
            self::WATER =>   asset('images/types/water_type.png'),
            self::ELECTRIC =>    asset('images/types/electric_type.png'),
            self::NORMAL =>   asset('images/types/normal_type.png'),
            self::BUG =>   asset('images/types/bug_type.png'),
            self::FLYING =>   asset('images/types/flying_type.png'),
            self::ROCK =>    asset('images/types/rock_type.png'),
            self::GROUND =>   asset('images/types/ground_type.png'),
            self::STEEL =>   asset('images/types/steel_type.png'),
            self::POISON =>   asset('images/types/poison_type.png'),
            self::FIGHTING =>   asset('images/types/fighting_type.png'),
            self::PSYCHIC =>   asset('images/types/psychic_type.png'),
            self::GHOST =>   asset('images/types/ghost_type.png'),
            self::DARK =>    asset('images/types/dark_type.png'),
            self::ICE =>   asset('images/types/ice_type.png'),
            self::FAIRY =>   asset('images/types/fairy_type.png'),
            self::DRAGON =>   asset('images/types/dragon_type.png'),
            self::NO => throw new \LogicException('Der Typ NO hat kein Asset.'),
        };
    }
}
