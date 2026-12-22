<?php

namespace App\Filament\Resources\Pokemons\Tables;

use App\Http\Enums\PokemonGenerations;
use App\Http\Enums\PokemonType;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PokemonsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->paginated([10, 25, 50, 100, 'all'])
            ->columns([
                TextColumn::make('poke_id')
                    ->numeric()                                     // Lässt nur Zahlen zu
                    ->sortable(),                                   // Lässt diese Daten sortierbar machen
                ImageColumn::make('sprite'),
                ImageColumn::make('sprite_shiny')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('name')
                    ->searchable(),                                 // Macht daten suchbar in einer Navigationsleiste
                TextColumn::make('type_1')
                    ->badge(PokemonType::class),
                TextColumn::make('type_2')
                    ->badge(PokemonType::class),
                TextColumn::make('evolution')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('first_appearance')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->dateTime()                                    // erstellt das Datum
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),   // Setzt die Sichtbarkeit auf Hidden automatisch
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type_1')
                    ->label('Typ 1')
                    ->options(PokemonType::class),
                SelectFilter::make('type_2')
                    ->label('Typ 2')
                    ->options(PokemonType::class),
                SelectFilter::make('first_appearance')
                    ->label('Generation')
                    ->options(PokemonGenerations::class),
                //...
            ]);
    }
}
