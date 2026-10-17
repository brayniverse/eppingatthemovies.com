import { Link } from '@inertiajs/react';
import PublicLayout from '@/components/public-layout';
import { FilmCard, FilmGrid } from '@/components/screening-details';
import Seo from '@/components/seo';
import { availabilityLabels } from '@/lib/screenings';
import { index } from '@/routes/films';
import type { ScreeningData } from '@/types';

function caption(film: ScreeningData): string {
    const when = `${film.dateShort.day} ${film.dateShort.num} ${film.dateShort.mon} · ${film.time}`;

    if (film.cancelled) {
        return `${when} · Cancelled`;
    }

    return film.availability
        ? `${when} · ${availabilityLabels[film.availability]}`
        : when;
}

/**
 * Group screenings under the month they're shown in, keeping their order.
 */
function byMonth(films: ScreeningData[]): [string, ScreeningData[]][] {
    const months = new Map<string, ScreeningData[]>();

    for (const film of films) {
        months.set(film.month, [...(months.get(film.month) ?? []), film]);
    }

    return [...months.entries()];
}

export default function WhatsOn({ films }: { films: ScreeningData[] }) {
    return (
        <PublicLayout>
            <Seo
                title="What's on"
                description="Every film coming up at Epping at the Movies, the community cinema at Epping Town Hall, with dates, times and tickets."
            />
            <h1
                style={{
                    fontFamily: 'var(--font-display)',
                    fontWeight: 700,
                    fontSize: 'clamp(2.2rem, 5vw, 3.4rem)',
                    margin: '0 0 12px',
                }}
            >
                What's on
            </h1>
            <p
                style={{
                    fontSize: '1.125rem',
                    color: 'var(--ink-700)',
                    margin: '0 0 40px',
                    maxWidth: '60ch',
                }}
            >
                Every film we have coming up at Epping Town Hall. Doors open
                half an hour before the film starts.
            </p>

            {films.length === 0 ? (
                <p style={{ fontSize: '1.125rem', color: 'var(--ink-700)' }}>
                    Our next programme is being finalised. Check back soon for
                    announcements.
                </p>
            ) : (
                byMonth(films).map(([month, monthFilms]) => (
                    <section key={month} style={{ marginBottom: 48 }}>
                        <h2
                            style={{
                                fontFamily: 'var(--font-display)',
                                fontWeight: 700,
                                fontSize: 'clamp(1.5rem, 3vw, 2rem)',
                                margin: '0 0 20px',
                            }}
                        >
                            {month}
                        </h2>
                        <FilmGrid>
                            {monthFilms.map((film) => (
                                <FilmCard
                                    key={film.id}
                                    film={film}
                                    caption={caption(film)}
                                />
                            ))}
                        </FilmGrid>
                    </section>
                ))
            )}

            <Link
                href={index()}
                style={{
                    color: 'var(--plum-600)',
                    fontWeight: 600,
                    textDecoration: 'underline',
                }}
            >
                Films we've shown before →
            </Link>
        </PublicLayout>
    );
}
