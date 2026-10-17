import { Link } from '@inertiajs/react';
import { Ticket } from 'lucide-react';
import EventbriteCheckoutLink from '@/components/eventbrite-checkout-link';
import PublicLayout from '@/components/public-layout';
import {
    FilmCard,
    FilmGrid,
    FilmPoster,
    KeyFacts,
} from '@/components/screening-details';
import Seo from '@/components/seo';
import { availabilityLabels, canBook } from '@/lib/screenings';
import { visit, whatsOn } from '@/routes';
import { index } from '@/routes/films';
import type { ScreeningData } from '@/types';

type Props = {
    film: ScreeningData & { isPast: boolean };
    seo: {
        title: string;
        description: string;
        image: string | null;
        jsonLd: Record<string, unknown>;
    };
    upcomingFilms: ScreeningData[];
};

const eyebrowStyle = {
    fontFamily: 'var(--font-ui)',
    fontSize: '1rem',
    fontWeight: 700,
    color: 'var(--plum-600)',
} as const;

const linkStyle = {
    color: 'var(--plum-600)',
    fontWeight: 600,
    textDecoration: 'underline',
};

function eyebrow(film: Props['film']): string {
    if (film.cancelled) {
        return `Cancelled · ${film.dateWithYear}`;
    }

    if (film.isPast) {
        return `Shown ${film.dateWithYear}`;
    }

    return `${film.date} · ${film.time}`;
}

function Booking({ film }: { film: Props['film'] }) {
    if (film.cancelled) {
        return (
            <p style={{ fontSize: '1.125rem', fontWeight: 600 }}>
                This screening has been cancelled.
            </p>
        );
    }

    if (film.isPast) {
        return (
            <p style={{ fontSize: '1.125rem', color: 'var(--ink-700)' }}>
                We showed this film on {film.dateWithYear}.
            </p>
        );
    }

    return (
        <div>
            <div
                style={{
                    display: 'flex',
                    flexWrap: 'wrap',
                    gap: 12,
                    alignItems: 'center',
                }}
            >
                {canBook(film) ? (
                    <EventbriteCheckoutLink
                        eventId={film.eventbriteEventId}
                        url={film.eventbriteUrl}
                        className="eatm-btn eatm-btn-marquee"
                    >
                        <Ticket size={18} /> Book on Eventbrite
                    </EventbriteCheckoutLink>
                ) : (
                    film.availability === 'sold_out' && (
                        <span
                            className="eatm-btn eatm-btn-marquee"
                            aria-disabled="true"
                            style={{ opacity: 0.6, cursor: 'not-allowed' }}
                        >
                            <Ticket size={18} /> Sold out
                        </span>
                    )
                )}
                {film.availability === 'few_left' && canBook(film) && (
                    <span style={{ ...eyebrowStyle, fontSize: '1rem' }}>
                        {availabilityLabels.few_left}
                    </span>
                )}
            </div>
            <p
                style={{
                    fontSize: '1rem',
                    color: 'var(--ink-500)',
                    marginTop: 12,
                }}
            >
                {film.availability === 'sold_out'
                    ? 'This screening is sold out.'
                    : film.eventbriteUrl
                      ? 'Book online or pay on the door — card only please.'
                      : 'Pay on the door — card only please.'}
            </p>
        </div>
    );
}

function UpcomingFilms({ films }: { films: ScreeningData[] }) {
    return (
        <section style={{ marginTop: 'clamp(48px, 8vw, 80px)' }}>
            <h2
                style={{
                    fontFamily: 'var(--font-display)',
                    fontWeight: 700,
                    fontSize: 'clamp(1.6rem, 3vw, 2.2rem)',
                    margin: '0 0 24px',
                }}
            >
                What's on next
            </h2>
            {films.length > 0 ? (
                <FilmGrid>
                    {films.map((upcoming) => (
                        <FilmCard
                            key={upcoming.id}
                            film={upcoming}
                            caption={`${upcoming.dateShort.day} · ${upcoming.dateShort.num} ${upcoming.dateShort.mon}`}
                        />
                    ))}
                </FilmGrid>
            ) : (
                <p style={{ fontSize: '1.125rem', color: 'var(--ink-700)' }}>
                    Our next programme is being finalised. Check back soon for
                    announcements.
                </p>
            )}
            <p
                style={{
                    display: 'flex',
                    flexWrap: 'wrap',
                    gap: 24,
                    marginTop: 32,
                }}
            >
                <Link href={whatsOn()} style={linkStyle}>
                    See the full programme →
                </Link>
                <Link href={index()} style={linkStyle}>
                    More films we've shown →
                </Link>
            </p>
        </section>
    );
}

export default function FilmShow({ film, seo, upcomingFilms }: Props) {
    const metaParts = [
        film.director,
        film.year,
        film.runtime ? `${film.runtime} min` : null,
        film.certificate ? `cert ${film.certificate}` : null,
    ].filter(Boolean);

    return (
        <PublicLayout>
            <Seo
                title={seo.title}
                description={seo.description}
                image={seo.image}
                jsonLd={seo.jsonLd}
            />
            <article
                className="eatm-stack-mobile"
                style={{
                    display: 'grid',
                    gridTemplateColumns: '1.2fr 0.8fr',
                    gap: 'clamp(32px, 5vw, 72px)',
                    alignItems: 'start',
                }}
            >
                <div>
                    <div style={eyebrowStyle}>{eyebrow(film)}</div>
                    <h1
                        style={{
                            fontFamily: 'var(--font-display)',
                            fontWeight: 700,
                            fontSize: 'clamp(2.4rem, 6vw, 4rem)',
                            lineHeight: 1.05,
                            letterSpacing: '-0.02em',
                            margin: '12px 0 8px',
                        }}
                    >
                        {film.title}
                    </h1>
                    {metaParts.length > 0 && (
                        <p
                            style={{
                                fontFamily: 'var(--font-display)',
                                fontStyle: 'italic',
                                fontSize: '1.125rem',
                                color: 'var(--ink-500)',
                                margin: '0 0 24px',
                            }}
                        >
                            {metaParts.join(' · ')}
                        </p>
                    )}
                    {film.synopsis && (
                        <p
                            style={{
                                fontSize: '1.1875rem',
                                lineHeight: 1.55,
                                color: 'var(--ink-700)',
                                maxWidth: '60ch',
                            }}
                        >
                            {film.synopsis}
                        </p>
                    )}
                    {film.cast.length > 0 && (
                        <p
                            style={{
                                fontSize: '1rem',
                                color: 'var(--ink-700)',
                            }}
                        >
                            <strong>Starring</strong> {film.cast.join(', ')}
                        </p>
                    )}
                    {film.accompaniment && (
                        <p
                            style={{
                                fontSize: '1rem',
                                color: 'var(--ink-700)',
                            }}
                        >
                            <strong>With live accompaniment by</strong>{' '}
                            {film.accompaniment}
                        </p>
                    )}
                    <div style={{ margin: '32px 0' }}>
                        <KeyFacts inverse={false} film={film} />
                        <Link
                            href={visit()}
                            style={{
                                ...linkStyle,
                                display: 'inline-block',
                                marginTop: 16,
                            }}
                        >
                            Getting here →
                        </Link>
                    </div>
                    <Booking film={film} />
                </div>
                <FilmPoster film={film} big />
            </article>
            {(film.isPast || film.cancelled) && (
                <UpcomingFilms films={upcomingFilms} />
            )}
        </PublicLayout>
    );
}
