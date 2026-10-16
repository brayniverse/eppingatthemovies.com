<?php

namespace App\Console\Commands;

use App\Models\Screening;
use App\Services\TmdbService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('screenings:copy-tmdb-data')]
#[Description('Fill in screening details that are blank from TMDB, for screenings created before details were stored on the screening')]
class CopyTmdbDataToScreenings extends Command
{
    /**
     * The screening columns that TMDB can fill in.
     *
     * @var list<string>
     */
    private const array FILM_COLUMNS = ['imdb_id', 'title', 'director', 'year', 'runtime', 'certificate', 'synopsis', 'cast', 'poster_url', 'backdrop_url'];

    /**
     * Execute the console command.
     */
    public function handle(TmdbService $tmdb): int
    {
        $updated = 0;

        Screening::withTrashed()->whereNotNull('tmdb_id')->each(function (Screening $screening) use ($tmdb, &$updated) {
            $film = $tmdb->getMovie($screening->tmdb_id);

            if ($film === null) {
                $this->components->warn("Could not fetch TMDB film {$screening->tmdb_id} for screening {$screening->id}.");

                return;
            }

            foreach (self::FILM_COLUMNS as $column) {
                if (blank($screening->{$column})) {
                    $screening->{$column} = $film[$column] ?? null;
                }
            }

            if ($screening->isDirty()) {
                $screening->save();
                $updated++;
            }
        });

        $this->components->info("Updated {$updated} screenings.");

        return self::SUCCESS;
    }
}
