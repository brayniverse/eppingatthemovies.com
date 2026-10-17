import { Link } from '@inertiajs/react';
import PublicLayout from '@/components/public-layout';
import { FilmCard, FilmGrid } from '@/components/screening-details';
import Seo from '@/components/seo';
import { whatsOn } from '@/routes';
import type { Paginated, ScreeningData } from '@/types';

export default function FilmsIndex({
    films,
}: {
    films: Paginated<ScreeningData>;
}) {
    return (
        <PublicLayout>
            <Seo
                title={
                    films.current_page > 1
                        ? `Films we've shown — page ${films.current_page}`
                        : "Films we've shown"
                }
                description="Every film Epping at the Movies has screened at Epping Town Hall, most recent first."
            />
            <h1
                style={{
                    fontFamily: 'var(--font-display)',
                    fontWeight: 700,
                    fontSize: 'clamp(2.2rem, 5vw, 3.4rem)',
                    margin: '0 0 12px',
                }}
            >
                Films we've shown
            </h1>
            <p
                style={{
                    fontSize: '1.125rem',
                    color: 'var(--ink-700)',
                    margin: '0 0 40px',
                    maxWidth: '60ch',
                }}
            >
                Every film we've screened, most recent first.{' '}
                <Link href={whatsOn()} style={{ color: 'var(--plum-600)' }}>
                    See what's on next
                </Link>
                .
            </p>

            {films.data.length === 0 ? (
                <p style={{ fontSize: '1.125rem', color: 'var(--ink-700)' }}>
                    Our first screening is coming soon.
                </p>
            ) : (
                <FilmGrid>
                    {films.data.map((film) => (
                        <FilmCard
                            key={film.id}
                            film={film}
                            caption={film.month}
                        />
                    ))}
                </FilmGrid>
            )}

            {(films.prev_page_url || films.next_page_url) && (
                <nav
                    style={{ display: 'flex', gap: 16, marginTop: 40 }}
                    aria-label="Pages"
                >
                    {films.prev_page_url && (
                        <Link href={films.prev_page_url}>
                            More recent films
                        </Link>
                    )}
                    {films.next_page_url && (
                        <Link href={films.next_page_url}>Older films</Link>
                    )}
                </nav>
            )}
        </PublicLayout>
    );
}
