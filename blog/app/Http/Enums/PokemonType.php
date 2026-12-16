<?php

namespace App\Http\Enums;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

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
            self::GRASS =>  new HtmlString('<img src="' . asset('images/types/grass_type.png') . '" alt="Pflanze" class="h-8">'),
            self::FIRE => new HtmlString('<img src="' . asset('images/types/fire_type.png') . '" alt="Pflanze" class="h-8">'),
            self::WATER => new HtmlString('<img src="' . asset('images/types/water_type.png') . '" alt="Pflanze" class="h-8">'),
            self::ELECTRIC =>  new HtmlString('<img src="' . asset('images/types/electric_type.png') . '" alt="Pflanze" class="h-8">'),
            self::NORMAL => new HtmlString('<img src="' . asset('images/types/normal_type.png') . '" alt="Pflanze" class="h-8">'),
            self::BUG => new HtmlString('<img src="' . asset('images/types/bug_type.png') . '" alt="Pflanze" class="h-8">'),
            self::FLYING => new HtmlString('<img src="' . asset('images/types/flying_type.png') . '" alt="Pflanze" class="h-8">'),
            self::ROCK =>  new HtmlString('<img src="' . asset('images/types/rock_type.png') . '" alt="Pflanze" class="h-8">'),
            self::GROUND => new HtmlString('<img src="' . asset('images/types/ground_type.png') . '" alt="Pflanze" class="h-8">'),
            self::STEEL => new HtmlString('<img src="' . asset('images/types/steel_type.png') . '" alt="Pflanze" class="h-8">'),
            self::POISON => new HtmlString('<img src="' . asset('images/types/poison_type.png') . '" alt="Pflanze" class="h-8">'),
            self::FIGHTING => new HtmlString('<img src="' . asset('images/types/fighting_type.png') . '" alt="Pflanze" class="h-8">'),
            self::PSYCHIC => new HtmlString('<img src="' . asset('images/types/psychic_type.png') . '" alt="Pflanze" class="h-8">'),
            self::GHOST => new HtmlString('<img src="' . asset('images/types/ghost_type.png') . '" alt="Pflanze" class="h-8">'),
            self::DARK =>  new HtmlString('<img src="' . asset('images/types/dark_type.png') . '" alt="Pflanze" class="h-8">'),
            self::ICE => new HtmlString('<img src="' . asset('images/types/ice_type.png') . '" alt="Pflanze" class="h-8">'),
            self::FAIRY => new HtmlString('<img src="' . asset('images/types/fairy_type.png') . '" alt="Pflanze" class="h-8">'),
            self::DRAGON => new HtmlString('<img src="' . asset('images/types/dragon_type.png') . '" alt="Pflanze" class="h-8">'),
            self::NO => '-',
        };
    }
}
