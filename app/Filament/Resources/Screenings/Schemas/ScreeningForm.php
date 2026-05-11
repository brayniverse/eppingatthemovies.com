<?php

namespace App\Filament\Resources\Screenings\Schemas;

use App\Services\TmdbService;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class ScreeningForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Film')
                    ->description('Search for a film to pre-fill the details, or enter them manually.')
                    ->schema([
                        \Filament\Forms\Components\Select::make('tmdb_id')
                            ->label('Search for film')
                            ->searchable()
                            ->getSearchResultsUsing(function (string $search, TmdbService $tmdb): array {
                                return collect($tmdb->search($search))
                                    ->mapWithKeys(fn ($movie) => [
                                        $movie['id'] => "{$movie['title']}" . ($movie['year'] ? " ({$movie['year']})" : ''),
                                    ])
                                    ->all();
                            })
                            ->getOptionLabelUsing(function ($value, TmdbService $tmdb): ?string {
                                if (! $value) {
                                    return null;
                                }

                                $movie = $tmdb->getMovie((int) $value);

                                if (! $movie) {
                                    return (string) $value;
                                }

                                return "{$movie['title']}" . ($movie['year'] ? " ({$movie['year']})" : '');
                            })
                            ->live()
                            ->afterStateUpdated(function ($state, Set $set, TmdbService $tmdb): void {
                                if (! $state) {
                                    return;
                                }

                                $movie = $tmdb->getMovie((int) $state);

                                if (! $movie) {
                                    Notification::make()
                                        ->warning()
                                        ->title('Could not load film details from TMDb')
                                        ->send();

                                    return;
                                }

                                $set('title', $movie['title']);
                                $set('director', $movie['director']);
                                $set('year', $movie['year']);
                                $set('runtime', $movie['runtime']);
                                $set('certificate', $movie['certificate']);
                                $set('synopsis', $movie['synopsis']);
                                $set('cast', $movie['cast']);
                                $set('poster_url', $movie['poster_url']);
                                $set('backdrop_url', $movie['backdrop_url']);

                                Notification::make()
                                    ->success()
                                    ->title('Film details fetched from TMDb')
                                    ->send();
                            })
                            ->hint('Type to search. Selecting a film pre-fills the details below.')
                            ->columnSpanFull(),

                        TextInput::make('title'),

                        TextInput::make('director'),

                        TextInput::make('year')
                            ->numeric()
                            ->minValue(1888)
                            ->maxValue(2099),

                        TextInput::make('runtime')
                            ->numeric()
                            ->suffix('mins')
                            ->minValue(1),

                        TextInput::make('certificate')
                            ->placeholder('U, PG, 12A, 15, 18…'),

                        Textarea::make('synopsis')
                            ->rows(4)
                            ->columnSpanFull(),

                        TagsInput::make('cast')
                            ->placeholder('Add cast member')
                            ->columnSpanFull(),

                        TextInput::make('poster_url')
                            ->label('Poster URL')
                            ->url()
                            ->columnSpanFull(),

                        TextInput::make('backdrop_url')
                            ->label('Backdrop URL')
                            ->url()
                            ->columnSpanFull(),
                    ]),

                Section::make('Screening details')
                    ->schema([
                        DateTimePicker::make('starts_at')
                            ->label('Date & time')
                            ->required()
                            ->seconds(false),

                        TextInput::make('location')
                            ->required(),

                        TextInput::make('adult_price')
                            ->label('Adult price')
                            ->prefix('£')
                            ->required()
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->default(7.00)
                            ->dehydrateStateUsing(fn ($state) => $state !== null ? (int) round((float) $state * 100) : null)
                            ->afterStateHydrated(fn ($component, $state) => $component->state($state !== null ? $state / 100 : null)),

                        TextInput::make('child_price')
                            ->label('Child price')
                            ->prefix('£')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->default(2.50)
                            ->hint('Leave empty for non-child-friendly screenings')
                            ->dehydrateStateUsing(fn ($state) => $state !== null ? (int) round((float) $state * 100) : null)
                            ->afterStateHydrated(fn ($component, $state) => $component->state($state !== null ? $state / 100 : null)),

                        DateTimePicker::make('visible_after')
                            ->label('Visible from')
                            ->seconds(false)
                            ->nullable()
                            ->hint('Leave empty to show immediately'),

                        TextInput::make('eventbrite_url')
                            ->label('Eventbrite URL')
                            ->url()
                            ->nullable()
                            ->placeholder('https://www.eventbrite.co.uk/e/…')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
