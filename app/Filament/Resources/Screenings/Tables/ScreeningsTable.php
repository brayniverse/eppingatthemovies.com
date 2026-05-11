<?php

namespace App\Filament\Resources\Screenings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ScreeningsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Film')
                    ->placeholder('—')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('starts_at')
                    ->label('Date & time')
                    ->dateTime('D j M Y · H:i')
                    ->sortable(),

                TextColumn::make('location')
                    ->sortable(),

                TextColumn::make('adult_price')
                    ->label('Adult')
                    ->formatStateUsing(fn ($state) => '£' . number_format($state / 100, 2)),

                TextColumn::make('visible_after')
                    ->label('Visible from')
                    ->dateTime('D j M Y · H:i')
                    ->placeholder('Immediately')
                    ->sortable(),
            ])
            ->filters([])
            ->defaultSort('starts_at', 'asc')
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
