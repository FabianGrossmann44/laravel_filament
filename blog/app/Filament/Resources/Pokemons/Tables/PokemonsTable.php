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
                    ->numeric()
                    ->sortable(),
                ImageColumn::make('sprite'),
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('type_1')
                    ->searchable(),
                TextColumn::make('type_2')
                    ->searchable(),
                TextColumn::make('evolution')
                    ->searchable(),
                TextColumn::make('first_appearance')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
