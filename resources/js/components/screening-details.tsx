import { Link } from '@inertiajs/react';
import { Banknote, Calendar, MapPin } from 'lucide-react';
import type { ReactNode } from 'react';
import { show } from '@/routes/films';
import type { ScreeningData } from '@/types';

const FALLBACK_GRADIENT =
    'linear-gradient(155deg, #0f0a1a 0%, #2c1832 35%, #4a1838 65%, #8a3a6b 100%)';

export function FilmPoster({
    film,
    big = false,
}: {
    film: {
        title: string | null;
        director?: string | null;
        year?: number | null;
        certificate?: string | null;
        posterUrl?: string | null;
    };
    big?: boolean;
}) {
    if (film.posterUrl) {
        return (
            <div
                style={{
                    position: 'relative',
                    width: '100%',
                    aspectRatio: '2 / 3',
                    borderRadius: 'var(--r-md)',
                    overflow: 'hidden',
                    boxShadow: big ? 'var(--shadow-lg)' : 'var(--shadow-md)',
                }}
            >
                <img
                    src={film.posterUrl}
                    alt={film.title ?? 'Film poster'}
                    style={{
                        width: '100%',
                        height: '100%',
                        objectFit: 'cover',
                        display: 'block',
                    }}
                />
            </div>
        );
    }

    return (
        <div
            style={{
                position: 'relative',
                width: '100%',
                aspectRatio: '2 / 3',
                borderRadius: 'var(--r-md)',
                overflow: 'hidden',
                background: FALLBACK_GRADIENT,
                boxShadow: big ? 'var(--shadow-lg)' : 'var(--shadow-md)',
                color: 'var(--cream-50)',
            }}
        >
            <div
                aria-hidden="true"
                style={{
                    position: 'absolute',
                    inset: 0,
                    backgroundImage: "url('/images/texture-paper.svg')",
                    backgroundSize: '200px',
                    opacity: 0.18,
                    mixBlendMode: 'overlay',
                }}
            />
            <div
                style={{
                    position: 'absolute',
                    top: 0,
                    left: 0,
                    right: 0,
                    padding: '14px 18px',
                    display: 'flex',
                    justifyContent: 'space-between',
                    alignItems: 'center',
                    fontFamily: 'var(--font-ui)',
                    fontSize: 11,
                    letterSpacing: '0.22em',
                    textTransform: 'uppercase',
                    color: 'rgba(255,236,200,.85)',
                    fontWeight: 600,
                }}
            >
                <span>Epping at the Movies</span>
                <span>Cert {film.certificate}</span>
            </div>
            <div
                style={{
                    position: 'absolute',
                    inset: 'auto 0 0 0',
                    padding: big ? '40px 28px 28px' : '28px 18px 20px',
                    background:
                        'linear-gradient(to top, rgba(0,0,0,.78), rgba(0,0,0,0))',
                }}
            >
                <div
                    style={{
                        fontFamily: 'var(--font-display)',
                        fontWeight: 700,
                        fontSize: big ? 'clamp(2.2rem, 5vw, 3.6rem)' : '1.6rem',
                        lineHeight: 0.95,
                        letterSpacing: '-0.02em',
                        color: 'var(--cream-50)',
                    }}
                >
                    {film.title}
                </div>
                <div
                    style={{
                        fontFamily: 'var(--font-display)',
                        fontStyle: 'italic',
                        fontSize: big ? 18 : 14,
                        fontWeight: 400,
                        color: 'rgba(253,240,216,.85)',
                        marginTop: big ? 10 : 4,
                    }}
                >
                    {film.director} · {film.year}
                </div>
            </div>
            <div
                aria-hidden="true"
                style={{
                    position: 'absolute',
                    top: '38%',
                    left: '50%',
                    transform: 'translate(-50%, -50%)',
                    width: big ? 90 : 60,
                    height: big ? 90 : 60,
                    border: '1.5px solid rgba(244,184,82,.45)',
                    borderRadius: '50%',
                    display: 'flex',
                    alignItems: 'center',
                    justifyContent: 'center',
                    fontFamily: 'var(--font-marquee)',
                    color: 'rgba(244,184,82,.9)',
                    fontSize: big ? 20 : 14,
                    letterSpacing: '0.05em',
                }}
            >
                EATM
            </div>
        </div>
    );
}

export function KeyFacts({
    inverse,
    film,
}: {
    inverse: boolean;
    film: ScreeningData;
}) {
    const head = inverse ? 'var(--marquee-500)' : 'var(--plum-600)';
    const items = [
        {
            icon: <Calendar size={18} color={head} />,
            head: film.date,
            sub: `Doors ${film.doorsTime} · Film ${film.time}`,
        },
        {
            icon: <MapPin size={18} color={head} />,
            head: film.location,
            sub: film.address?.split('\n').join(', '),
        },
        {
            icon: <Banknote size={18} color={head} />,
            head: `${film.adultPrice} adults`,
            sub: `${film.priceNote} · Card on the door`,
        },
    ];

    return (
        <ul
            style={{
                listStyle: 'none',
                padding: 0,
                margin: 0,
                display: 'grid',
                gap: 14,
            }}
        >
            {items.map((item, i) => (
                <li
                    key={i}
                    style={{
                        display: 'flex',
                        gap: 14,
                        alignItems: 'flex-start',
                    }}
                >
                    <span
                        style={{
                            width: 38,
                            height: 38,
                            borderRadius: 999,
                            background: inverse
                                ? 'rgba(244,184,82,.12)'
                                : 'var(--marquee-100)',
                            display: 'grid',
                            placeItems: 'center',
                            flexShrink: 0,
                        }}
                    >
                        {item.icon}
                    </span>
                    <div>
                        <div
                            style={{
                                fontFamily: 'var(--font-ui)',
                                fontWeight: 700,
                                fontSize: 17,
                                color: inverse
                                    ? 'var(--cream-50)'
                                    : 'var(--ink-900)',
                            }}
                        >
                            {item.head}
                        </div>
                        <div
                            style={{
                                fontFamily: 'var(--font-body)',
                                fontSize: 15,
                                color: inverse
                                    ? 'rgba(245,236,217,.85)'
                                    : 'var(--ink-700)',
                            }}
                        >
                            {item.sub}
                        </div>
                    </div>
                </li>
            ))}
        </ul>
    );
}

/**
 * A poster and title linking to the film's page, for grids of screenings.
 */
export function FilmCard({
    film,
    caption,
}: {
    film: ScreeningData;
    caption: string;
}) {
    return (
        <Link
            href={show(film.slug)}
            style={{ color: 'inherit', textDecoration: 'none' }}
        >
            <FilmPoster film={film} />
            <div
                style={{
                    fontFamily: 'var(--font-ui)',
                    fontSize: 13,
                    fontWeight: 700,
                    letterSpacing: '0.16em',
                    textTransform: 'uppercase',
                    color: 'var(--plum-600)',
                    marginTop: 12,
                }}
            >
                {caption}
            </div>
            <div
                style={{
                    fontFamily: 'var(--font-display)',
                    fontWeight: 700,
                    fontSize: 20,
                    marginTop: 4,
                }}
            >
                {film.title}
            </div>
        </Link>
    );
}

/**
 * A responsive grid for film cards.
 */
export function FilmGrid({ children }: { children: ReactNode }) {
    return (
        <div
            style={{
                display: 'grid',
                gridTemplateColumns: 'repeat(auto-fill, minmax(180px, 1fr))',
                gap: 24,
            }}
        >
            {children}
        </div>
    );
}
