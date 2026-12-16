<?php

namespace App\Filament\Resources\Pokemons\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PokemonsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('poke_id')
                    ->numeric()                                     // Lässt nur Zahlen zu
                    ->sortable(),                                   // Lässt diese Daten sortierbar machen
                ImageColumn::make('sprite'),
                TextColumn::make('name')
                    ->searchable(),                                 // Macht daten suchbar in einer Navigationsleiste
                TextColumn::make('type_1')
                    ->searchable(),
                TextColumn::make('type_2')
                    ->searchable(),
                TextColumn::make('evolution')
                    ->searchable(),
                TextColumn::make('first_appearance')
                    ->searchable(),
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
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
