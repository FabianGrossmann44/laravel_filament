<?php

namespace App\Http\Enums;

use Illuminate\Support\HtmlString;
use Filament\Support\Colors\Color;
use Illuminate\Support\Facades\Http;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;
use Filament\Support\Contracts\HasDescription;

enum PokemonType: string implements HasLabel, HasDescription, HasColor
{
    case GRASS = 'grass';
    case FIRE = 'fire';
    case WATER = 'water';
    case ELECTRIC = 'electric';
    case NORMAL = 'normal';
    case BUG = 'bug';
    case FLYING = 'flying';
    case ROCK = 'rock';
    case GROUND = 'ground';
    case STEEL = 'steel';
    case POISON = 'poison';
    case FIGHTING = 'fighting';
    case PSYCHIC = 'psychic';
    case GHOST = 'ghost';
    case DARK = 'dark';
    case ICE = 'ice';
    case FAIRY = 'fairy';
    case DRAGON = 'dragon';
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
            self::NO => '-',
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
            self::GRASS     => asset('images/types/grass_type.png'),
            self::FIRE      =>   asset('images/types/fire_type.png'),
            self::WATER     =>   asset('images/types/water_type.png'),
            self::ELECTRIC  =>    asset('images/types/electric_type.png'),
            self::NORMAL    =>   asset('images/types/normal_type.png'),
            self::BUG       =>   asset('images/types/bug_type.png'),
            self::FLYING    =>   asset('images/types/flying_type.png'),
            self::ROCK      =>    asset('images/types/rock_type.png'),
            self::GROUND    =>   asset('images/types/ground_type.png'),
            self::STEEL     =>   asset('images/types/steel_type.png'),
            self::POISON    =>   asset('images/types/poison_type.png'),
            self::FIGHTING  =>   asset('images/types/fighting_type.png'),
            self::PSYCHIC   =>   asset('images/types/psychic_type.png'),
            self::GHOST     =>   asset('images/types/ghost_type.png'),
            self::DARK      =>    asset('images/types/dark_type.png'),
            self::ICE       =>   asset('images/types/ice_type.png'),
            self::FAIRY     =>   asset('images/types/fairy_type.png'),
            self::DRAGON    =>   asset('images/types/dragon_type.png'),
            self::NO        => throw new \LogicException('Der Typ NO hat kein Asset.'),
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::GRASS => Color::hex('#14b51e'),
            self::FIRE => Color::hex('#fb542b'),
            self::WATER => Color::hex('#0945e7'),
            self::ELECTRIC => Color::hex('#e2e723'),
            self::NORMAL => Color::hex('#bdbdbd'),
            self::BUG => Color::hex('#8ad04c'),
            self::FLYING => Color::hex('#23cfee'),
            self::ROCK => Color::hex('#ad9359'),
            self::GROUND => Color::hex('#431e07'),
            self::STEEL => Color::hex('#628e9e'),
            self::POISON => Color::hex('#9833d0'),
            self::FIGHTING => Color::hex('#ed7f0a'),
            self::PSYCHIC => Color::hex('#ed0aad'),
            self::GHOST => Color::hex('#66135f'),
            self::DARK => Color::hex('#3b2a20'),
            self::ICE => Color::hex('#06c4ff'),
            self::FAIRY => Color::hex('#e787d8'),
            self::DRAGON => Color::hex('#010369'),
            self::NO => Color::hex('#ffffff')
        };
    }
}
