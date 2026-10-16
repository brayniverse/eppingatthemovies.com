import { useState } from 'react';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { index, show } from '@/routes/admin/programme/films';

type FilmResult = {
    id: number;
    title: string;
    year: number | null;
    poster_url: string | null;
};

export type FilmDetails = {
    tmdb_id: number;
    imdb_id: string | null;
    title: string;
    year: number | null;
    runtime: number | null;
    synopsis: string | null;
    certificate: string | null;
    director: string | null;
    cast: string[];
    poster_url: string | null;
    backdrop_url: string | null;
};

async function getJson<T>(url: string): Promise<T> {
    const response = await fetch(url, {
        headers: { Accept: 'application/json' },
        credentials: 'same-origin',
    });

    if (!response.ok) {
        throw new Error(`Request failed with status ${response.status}`);
    }

    return response.json() as Promise<T>;
}

/**
 * Searches TMDB and hands the chosen film's details to the form to copy in.
 */
export default function FilmSearch({
    onSelect,
}: {
    onSelect: (film: FilmDetails) => void;
}) {
    const [query, setQuery] = useState('');
    const [results, setResults] = useState<FilmResult[] | null>(null);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState<string | null>(null);

    async function search(event: { preventDefault: () => void }) {
        event.preventDefault();
        setLoading(true);
        setError(null);

        try {
            const data = await getJson<{ results: FilmResult[] }>(
                index.url({ query: { query } }),
            );
            setResults(data.results);
        } catch {
            setError('Could not search TMDB. Try again in a moment.');
        } finally {
            setLoading(false);
        }
    }

    async function choose(film: FilmResult) {
        setLoading(true);
        setError(null);

        try {
            const data = await getJson<{ film: FilmDetails }>(
                show.url(film.id),
            );
            onSelect(data.film);
            setResults(null);
            setQuery('');
        } catch {
            setError('Could not load that film from TMDB.');
        } finally {
            setLoading(false);
        }
    }

    return (
        <div className="space-y-3 rounded-xl border border-sidebar-border/70 p-4 dark:border-sidebar-border">
            <div className="text-sm font-medium">Find a film on TMDB</div>
            <p className="text-sm text-muted-foreground">
                Choosing a film copies its details into the form below, where
                you can change them.
            </p>
            <div className="flex gap-2">
                <Input
                    type="search"
                    value={query}
                    onChange={(event) => setQuery(event.target.value)}
                    onKeyDown={(event) => {
                        if (event.key === 'Enter') {
                            void search(event);
                        }
                    }}
                    placeholder="Film title"
                    aria-label="Film title"
                />
                <Button
                    type="button"
                    variant="secondary"
                    disabled={loading || query.trim() === ''}
                    onClick={(event) => void search(event)}
                >
                    Search
                </Button>
            </div>
            {error && <p className="text-sm text-red-600">{error}</p>}
            {results !== null && (
                <ul className="divide-y rounded-md border">
                    {results.length === 0 && (
                        <li className="p-3 text-sm text-muted-foreground">
                            No films found.
                        </li>
                    )}
                    {results.map((film) => (
                        <li key={film.id}>
                            <button
                                type="button"
                                onClick={() => void choose(film)}
                                disabled={loading}
                                className="flex w-full items-center gap-3 p-3 text-left text-sm hover:bg-accent"
                            >
                                {film.poster_url ? (
                                    <img
                                        src={film.poster_url}
                                        alt=""
                                        className="h-12 w-8 rounded object-cover"
                                    />
                                ) : (
                                    <div className="h-12 w-8 rounded bg-muted" />
                                )}
                                <span>
                                    {film.title}
                                    {film.year && (
                                        <span className="text-muted-foreground">
                                            {' '}
                                            ({film.year})
                                        </span>
                                    )}
                                </span>
                            </button>
                        </li>
                    ))}
                </ul>
            )}
        </div>
    );
}
