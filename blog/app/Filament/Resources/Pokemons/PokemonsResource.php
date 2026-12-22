<?php

namespace App\Filament\Resources\Pokemons;

use App\Filament\Resources\Pokemons\Pages\CreatePokemons;
use App\Filament\Resources\Pokemons\Pages\EditPokemons;
use App\Filament\Resources\Pokemons\Pages\ListPokemons;
use App\Filament\Resources\Pokemons\Pages\ViewPokemons;
use App\Filament\Resources\Pokemons\Schemas\PokemonsForm;
use App\Filament\Resources\Pokemons\Schemas\PokemonsInfolist;
use App\Filament\Resources\Pokemons\Tables\PokemonsTable;
use App\Models\Pokemons;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PokemonsResource extends Resource
{
    protected static ?string $model = Pokemons::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return PokemonsForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PokemonsInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PokemonsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPokemons::route('/'),
            'create' => CreatePokemons::route('/create'),
            'view' => ViewPokemons::route('/{record}'),
            'edit' => EditPokemons::route('/{record}/edit'),
        ];
    }
}
