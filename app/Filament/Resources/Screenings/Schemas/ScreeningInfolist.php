<?php

namespace App\Filament\Resources\Screenings\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ScreeningInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Screening')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('starts_at')
                            ->label('Date & time')
                            ->dateTime('D j M Y · H:i'),

                        TextEntry::make('location'),

                        TextEntry::make('visible_after')
                            ->label('Visible from')
                            ->dateTime('D j M Y · H:i')
                            ->placeholder('Immediately'),

                        TextEntry::make('adult_price')
                            ->label('Adult price')
                            ->formatStateUsing(fn ($state) => '£' . number_format($state / 100, 2)),

                        TextEntry::make('child_price')
                            ->label('Child price')
                            ->formatStateUsing(fn ($state) => $state !== null ? '£' . number_format($state / 100, 2) : '—')
                            ->placeholder('Not applicable'),

                        TextEntry::make('eventbrite_url')
                            ->label('Eventbrite URL')
                            ->url()
                            ->placeholder('Not set')
                            ->columnSpanFull(),
                    ]),

                Section::make('Film')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('effective_title')->label('Title'),
                        TextEntry::make('effective_director')->label('Director'),
                        TextEntry::make('effective_year')->label('Year'),
                        TextEntry::make('effective_runtime')->label('Runtime')->suffix(' mins'),
                        TextEntry::make('effective_certificate')->label('Certificate'),
                        TextEntry::make('imdb_id')->label('IMDb ID'),
                        TextEntry::make('tmdb_id')->label('TMDb ID'),
                        TextEntry::make('effective_synopsis')
                            ->label('Synopsis')
                            ->columnSpanFull(),
                        TextEntry::make('effective_cast')
                            ->label('Cast')
                            ->formatStateUsing(fn ($state) => is_array($state) ? implode(', ', $state) : $state)
                            ->columnSpanFull(),
                    ]),

                Section::make('Artwork')
                    ->columns(2)
                    ->schema([
                        ImageEntry::make('effective_poster_url')
                            ->label('Poster')
                            ->height(300),

                        ImageEntry::make('effective_backdrop_url')
                            ->label('Backdrop')
                            ->height(300),
                    ]),
            ]);
    }
}
