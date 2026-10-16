import { Head } from '@inertiajs/react';
import {
    Accessibility,
    ArrowRight,
    Banknote,
    Calendar,
    Camera,
    CheckCircle,
    CircleParking,
    Clock,
    DoorOpen,
    Film,
    Landmark,
    Mail,
    MapPin,
    Megaphone,
    Menu,
    Phone,
    Projector,
    Quote,
    Sparkles,
    ThumbsUp,
    Ticket,
    TrainFront,
    Wine,
    X,
} from 'lucide-react';
import type { FormEvent} from 'react';
import { useState } from 'react';

// ---------- Types ----------

interface ScreeningData {
    id: number;
    title: string | null;
    director: string | null;
    year: number | null;
    runtime: number | null;
    certificate: string | null;
    synopsis: string | null;
    cast: string[];
    posterUrl: string | null;
    backdropUrl: string | null;
    date: string;
    dateShort: { day: string; num: string; mon: string };
    time: string;
    doorsTime: string;
    adultPrice: string;
    childPrice: string;
    location: string | null;
    address: string | null;
    eventbriteUrl: string | null;
    cancelled: boolean;
}

interface VolunteerRole {
    id: string;
    title: string;
    icon: string;
    need: string;
    urgent?: boolean;
    skills: string[];
    commit: string;
    blurb: string;
}

interface Sponsor {
    name: string;
    role: string;
}

interface SocialPost {
    type: 'photo' | 'quote';
    caption: string;
    date: string;
    tone: 'warm' | 'yellow' | 'plum';
}

const VOLUNTEER_ROLES: VolunteerRole[] = [
    {
        id: 'projection',
        title: 'Projection & sound',
        icon: 'projector',
        need: '1 needed',
        urgent: true,
        skills: ['Comfortable with AV kit', 'Or willing to be trained'],
        commit: 'On the night, ~5 hrs',
        blurb: "Set up and run the projector and sound. We'll show you the ropes alongside an experienced volunteer.",
    },
    {
        id: 'bar',
        title: 'Bar volunteer',
        icon: 'wine',
        need: 'Always welcome',
        skills: ['Personal Licence a plus, not required', 'Cash & card handling'],
        commit: '6:30–10:30pm on a screening day',
        blurb: 'Pour wine and beer, restock during the film, count up after. Training given.',
    },
    {
        id: 'marketing',
        title: 'Social & marketing',
        icon: 'megaphone',
        need: '1–2 needed',
        urgent: true,
        skills: ['Instagram / Facebook posting', 'Canva or similar a plus'],
        commit: '1–2 hrs a month from home',
        blurb: 'Help us reach more of Epping. Schedule the monthly post run, design the odd flyer.',
    },
    {
        id: 'front',
        title: 'Front of house',
        icon: 'door-open',
        need: 'Always welcome',
        skills: ['A friendly face', 'Happy to chat with strangers'],
        commit: '6:45–8pm on a screening day',
        blurb: 'Welcome people in, scan tickets, hand out programmes. Easiest way to start.',
    },
    {
        id: 'programme',
        title: 'Programming committee',
        icon: 'film',
        need: 'Open to enthusiasts',
        skills: ['You watch a lot of films', 'Will champion a title'],
        commit: 'One evening every two months',
        blurb: 'Help pick what we screen next year. Bring titles, watch shortlists, vote.',
    },
    {
        id: 'trustee',
        title: 'Trustee · treasurer',
        icon: 'landmark',
        need: '1 needed',
        urgent: true,
        skills: ['Bookkeeping or finance background', 'Charity governance experience welcome'],
        commit: '~2 hrs a month + quarterly meeting',
        blurb: 'Keep the books, file with the Charity Commission, sense-check our spend.',
    },
];

const SPONSORS: Sponsor[] = [
    { name: 'Hammond and Smith', role: 'Estate Agents' },
    { name: 'Home Instead', role: 'Home Care' },
    { name: 'Epping Town Council', role: '' },
];

const SOCIAL_POSTS: SocialPost[] = [
    { type: 'photo', caption: 'Full house for The Holdovers — thank you Epping!', date: '2 months ago', tone: 'warm' },
    {
        type: 'quote',
        caption: "The bar opens at 7. Don't be the one who arrives at 7:29.",
        date: '1 month ago',
        tone: 'yellow',
    },
    { type: 'photo', caption: 'May posters going up around town this morning', date: '2 weeks ago', tone: 'plum' },
    { type: 'photo', caption: "Friday's volunteer crew. Heroes, all of them.", date: 'Yesterday', tone: 'warm' },
];

// ---------- Shared components ----------

function AwningBand({ height = 12 }: { height?: number }) {
    return <div aria-hidden="true" className="eatm-awning-band" style={{ height }} />;
}

function BulbRow({ count = 11 }: { count?: number }) {
    return (
        <div className="eatm-bulb-row">
            {Array.from({ length: count }).map((_, i) => (
                <span key={i} className={`eatm-bulb${i % 2 ? ' dim' : ''}`} />
            ))}
        </div>
    );
}

function RoleIcon({ name }: { name: string }) {
    const props = { size: 22, color: 'var(--marquee-500)' };

    switch (name) {
        case 'projector':
            return <Projector {...props} />;
        case 'wine':
            return <Wine {...props} />;
        case 'megaphone':
            return <Megaphone {...props} />;
        case 'door-open':
            return <DoorOpen {...props} />;
        case 'film':
            return <Film {...props} />;
        case 'landmark':
            return <Landmark {...props} />;
        default:
            return null;
    }
}

const FALLBACK_GRADIENT = 'linear-gradient(155deg, #0f0a1a 0%, #2c1832 35%, #4a1838 65%, #8a3a6b 100%)';

function PosterPlaceholder({
    film,
    big = false,
}: {
    film: { title: string | null; director?: string | null; year?: number | null; certificate?: string | null; posterUrl?: string | null };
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
                    style={{ width: '100%', height: '100%', objectFit: 'cover', display: 'block' }}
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
                    background: 'linear-gradient(to top, rgba(0,0,0,.78), rgba(0,0,0,0))',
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

function SectionHeader({
    eyebrow,
    title,
    sub,
    align = 'left',
    inverse = false,
    action,
}: {
    eyebrow?: string;
    title: string;
    sub?: string | null;
    align?: 'left' | 'center';
    inverse?: boolean;
    action?: React.ReactNode;
}) {
    return (
        <div
            style={{
                textAlign: align,
                marginBottom: 'var(--s-6)',
                display: action ? 'flex' : 'block',
                alignItems: action ? 'flex-end' : undefined,
                justifyContent: action ? 'space-between' : undefined,
                gap: action ? 'var(--s-5)' : undefined,
                flexWrap: action ? 'wrap' : undefined,
            }}
        >
            <div style={{ maxWidth: 640 }}>
                {eyebrow && (
                    <div
                        className="eatm-eyebrow"
                        style={{ color: inverse ? 'var(--marquee-500)' : 'var(--plum-600)' }}
                    >
                        {eyebrow}
                    </div>
                )}
                <h2
                    style={{
                        fontFamily: 'var(--font-display)',
                        fontWeight: 700,
                        fontSize: 'clamp(1.75rem, 3.5vw, 2.4rem)',
                        lineHeight: 1.1,
                        letterSpacing: '-0.01em',
                        color: inverse ? 'var(--cream-50)' : 'var(--plum-800)',
                        margin: '8px 0 6px',
                    }}
                >
                    {title}
                </h2>
                {sub && (
                    <p
                        style={{
                            fontSize: 17,
                            color: inverse ? 'rgba(245,236,217,.78)' : 'var(--ink-700)',
                            lineHeight: 1.5,
                            margin: 0,
                            maxWidth: '60ch',
                        }}
                    >
                        {sub}
                    </p>
                )}
            </div>
            {action}
        </div>
    );
}

// ---------- Site header ----------

function SiteHeader({ nextFilm }: { nextFilm: ScreeningData | null }) {
    const [open, setOpen] = useState(false);

    const nav = [
        { id: 'whatson', label: "What's on", href: '#whatson' },
        { id: 'find', label: 'Find us', href: '#find' },
        { id: 'volunteer', label: 'Volunteer', href: '#volunteer' },
        { id: 'about', label: 'About', href: '#about' },
    ];

    return (
        <header
            style={{
                position: 'sticky',
                top: 0,
                zIndex: 30,
                background: 'rgba(251, 246, 236, 0.92)',
                backdropFilter: 'blur(12px)',
                WebkitBackdropFilter: 'blur(12px)',
                borderBottom: '1px solid var(--eatm-border)',
            }}
        >
            <AwningBand height={8} />
            <div
                className="eatm-container"
                style={{ padding: '14px var(--gutter)', display: 'flex', alignItems: 'center', gap: 'var(--s-5)' }}
            >
                <a
                    href="#top"
                    style={{ textDecoration: 'none', display: 'flex', alignItems: 'center', gap: 12, flexShrink: 0 }}
                >
                    <img src="/images/tree-plum.svg" alt="" style={{ height: 48, display: 'block' }} />
                    <span
                        style={{
                            fontFamily: 'var(--font-display)',
                            fontWeight: 700,
                            fontSize: 22,
                            color: 'var(--plum-700)',
                            letterSpacing: '0.005em',
                            whiteSpace: 'nowrap',
                            lineHeight: 1.05,
                        }}
                    >
                        Epping{' '}
                        <span style={{ fontStyle: 'italic', fontWeight: 400, color: 'var(--plum-600)' }}>
                            at the
                        </span>{' '}
                        Movies
                    </span>
                </a>

                <nav
                    className="eatm-nav-desktop"
                    style={{ marginLeft: 'auto', gap: 'var(--s-6)', alignItems: 'center' }}
                >
                    {nav.map((n) => (
                        <a key={n.id} href={n.href} className="eatm-nav-link">
                            {n.label}
                        </a>
                    ))}
                    {nextFilm?.eventbriteUrl ? (
                        <a
                            href={nextFilm.eventbriteUrl}
                            target="_blank"
                            rel="noopener noreferrer"
                            className="eatm-btn eatm-btn-marquee"
                        >
                            Book tickets
                        </a>
                    ) : (
                        <a href="#whatson" className="eatm-btn eatm-btn-marquee">
                            What's on
                        </a>
                    )}
                </nav>

                <div
                    className="eatm-nav-mobile"
                    style={{ marginLeft: 'auto', gap: 10, alignItems: 'center' }}
                >
                    {nextFilm?.eventbriteUrl ? (
                        <a
                            href={nextFilm.eventbriteUrl}
                            target="_blank"
                            rel="noopener noreferrer"
                            className="eatm-btn eatm-btn-marquee"
                            style={{ padding: '10px 16px', fontSize: 14, minHeight: 44 }}
                        >
                            Book tickets
                        </a>
                    ) : (
                        <a
                            href="#whatson"
                            className="eatm-btn eatm-btn-marquee"
                            style={{ padding: '10px 16px', fontSize: 14, minHeight: 44 }}
                        >
                            What's on
                        </a>
                    )}
                    <button
                        aria-label={open ? 'Close menu' : 'Open menu'}
                        aria-expanded={open}
                        onClick={() => setOpen(!open)}
                        style={{
                            width: 48,
                            height: 48,
                            borderRadius: 8,
                            border: '1.5px solid var(--eatm-border-strong)',
                            background: 'transparent',
                            cursor: 'pointer',
                            display: 'flex',
                            alignItems: 'center',
                            justifyContent: 'center',
                            color: 'var(--plum-700)',
                        }}
                    >
                        {open ? <X size={24} /> : <Menu size={24} />}
                    </button>
                </div>
            </div>

            {open && (
                <div
                    style={{
                        borderTop: '1px solid var(--eatm-border)',
                        background: 'var(--cream-50)',
                        padding: '8px var(--gutter) 16px',
                    }}
                >
                    <ul style={{ listStyle: 'none', margin: 0, padding: 0 }}>
                        {nav.map((n) => (
                            <li key={n.id}>
                                <a
                                    href={n.href}
                                    onClick={() => setOpen(false)}
                                    style={{
                                        display: 'block',
                                        padding: '16px 4px',
                                        fontFamily: 'var(--font-ui)',
                                        fontWeight: 500,
                                        fontSize: 18,
                                        color: 'var(--ink-900)',
                                        textDecoration: 'none',
                                        borderBottom: '1px solid var(--eatm-border)',
                                    }}
                                >
                                    {n.label}
                                </a>
                            </li>
                        ))}
                    </ul>
                </div>
            )}
        </header>
    );
}

// ---------- Hero ----------

function KeyFacts({ inverse, film }: { inverse: boolean; film: ScreeningData }) {
    const head = inverse ? 'var(--marquee-500)' : 'var(--plum-600)';
    const items = [
        { icon: <Calendar size={18} color={head} />, head: film.date, sub: `Doors ${film.doorsTime} · Film ${film.time}` },
        { icon: <MapPin size={18} color={head} />, head: film.location, sub: film.address?.split('\n').join(', ') },
        { icon: <Banknote size={18} color={head} />, head: `${film.adultPrice} adults`, sub: 'Card on the door' },
    ];

    return (
        <ul style={{ listStyle: 'none', padding: 0, margin: 0, display: 'grid', gap: 14 }}>
            {items.map((item, i) => (
                <li key={i} style={{ display: 'flex', gap: 14, alignItems: 'flex-start' }}>
                    <span
                        style={{
                            width: 38,
                            height: 38,
                            borderRadius: 999,
                            background: inverse ? 'rgba(244,184,82,.12)' : 'var(--marquee-100)',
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
                                color: inverse ? 'var(--cream-50)' : 'var(--ink-900)',
                            }}
                        >
                            {item.head}
                        </div>
                        <div
                            style={{
                                fontFamily: 'var(--font-body)',
                                fontSize: 15,
                                color: inverse ? 'rgba(245,236,217,.85)' : 'var(--ink-700)',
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

function HeroPoster({ film }: { film: ScreeningData | null }) {
    if (!film) {
        return (
            <section
                aria-labelledby="hero-title"
                style={{ background: 'var(--plum-800)', color: 'var(--cream-50)', position: 'relative', overflow: 'hidden' }}
            >
                <div
                    className="eatm-container"
                    style={{ padding: 'clamp(56px, 8vw, 96px) var(--gutter)', textAlign: 'center' }}
                >
                    <div className="eatm-eyebrow" style={{ color: 'var(--marquee-500)', fontSize: 13 }}>
                        Coming soon
                    </div>
                    <h1
                        id="hero-title"
                        style={{
                            fontFamily: 'var(--font-display)',
                            fontWeight: 700,
                            fontSize: 'clamp(2rem, 5vw, 3.5rem)',
                            lineHeight: 1.1,
                            color: 'var(--cream-50)',
                            margin: '16px 0 12px',
                        }}
                    >
                        Screenings coming soon
                    </h1>
                    <p style={{ fontSize: 18, color: 'rgba(245,236,217,.78)', maxWidth: '50ch', margin: '0 auto' }}>
                        Our next programme is being finalised. Check back soon or follow us on social media for
                        announcements.
                    </p>
                </div>
            </section>
        );
    }

    const metaParts = [film.director, film.year, film.runtime ? `${film.runtime} min` : null, film.certificate ? `cert ${film.certificate}` : null].filter(Boolean);

    return (
        <section
            aria-labelledby="hero-title"
            style={{ background: 'var(--plum-800)', color: 'var(--cream-50)', position: 'relative', overflow: 'hidden' }}
        >
            <div
                className="eatm-container eatm-stack-mobile"
                style={{
                    padding: 'clamp(40px, 7vw, 88px) var(--gutter) clamp(48px, 7vw, 96px)',
                    display: 'grid',
                    gridTemplateColumns: '1.1fr 0.9fr',
                    gap: 'clamp(32px, 5vw, 72px)',
                    alignItems: 'center',
                }}
            >
                <div>
                    <div className="eatm-eyebrow" style={{ color: 'var(--marquee-500)', fontSize: 13 }}>
                        {film.cancelled ? 'Cancelled' : 'Next screening'} · {film.date} · {film.time}
                    </div>
                    <h1
                        id="hero-title"
                        style={{
                            fontFamily: 'var(--font-display)',
                            fontWeight: 700,
                            fontSize: 'clamp(2.6rem, 6vw, 4.6rem)',
                            lineHeight: 1.0,
                            letterSpacing: '-0.02em',
                            margin: '12px 0 18px',
                            color: 'var(--cream-50)',
                        }}
                    >
                        <em style={{ fontWeight: 700 }}>{film.title ?? 'Coming soon'}</em>
                        {metaParts.length > 0 && (
                            <span
                                style={{
                                    display: 'block',
                                    fontFamily: 'var(--font-body)',
                                    fontStyle: 'italic',
                                    fontWeight: 400,
                                    fontSize: '0.42em',
                                    color: 'rgba(245,236,217,.7)',
                                    letterSpacing: 0,
                                    marginTop: 12,
                                }}
                            >
                                {metaParts.join(' · ')}
                            </span>
                        )}
                    </h1>
                    {film.synopsis && (
                        <p
                            style={{
                                fontSize: 19,
                                lineHeight: 1.55,
                                color: 'rgba(245,236,217,.88)',
                                maxWidth: '52ch',
                                marginBottom: 'var(--s-6)',
                            }}
                        >
                            {film.synopsis}
                        </p>
                    )}
                    <KeyFacts inverse={true} film={film} />
                    <div style={{ display: 'flex', flexWrap: 'wrap', gap: 12, marginTop: 'var(--s-6)' }}>
                        {film.eventbriteUrl && !film.cancelled ? (
                            <a
                                href={film.eventbriteUrl}
                                target="_blank"
                                rel="noopener noreferrer"
                                className="eatm-btn eatm-btn-marquee"
                                style={{ boxShadow: 'var(--glow-marquee)' }}
                            >
                                <Ticket size={18} /> Book on Eventbrite
                            </a>
                        ) : (
                            <a
                                href="#whatson"
                                className="eatm-btn eatm-btn-marquee"
                                style={{ boxShadow: 'var(--glow-marquee)' }}
                            >
                                <Ticket size={18} /> See full programme
                            </a>
                        )}
                    </div>
                    <p style={{ fontSize: 14, color: 'rgba(245,236,217,.65)', marginTop: 14, marginBottom: 0 }}>
                        {film.cancelled
                            ? 'This screening has been cancelled.'
                            : film.eventbriteUrl
                              ? 'Book online or pay on the door — card only please.'
                              : 'Pay on the door — card only please.'}
                    </p>
                </div>

                <div style={{ position: 'relative' }}>
                    <PosterPlaceholder film={film} big />
                    <div
                        style={{
                            position: 'absolute',
                            top: -14,
                            right: -14,
                            background: 'var(--marquee-500)',
                            color: 'var(--plum-900)',
                            padding: '10px 16px',
                            borderRadius: 999,
                            fontFamily: 'var(--font-ui)',
                            fontWeight: 700,
                            fontSize: 13,
                            letterSpacing: '0.08em',
                            textTransform: 'uppercase',
                            boxShadow: 'var(--shadow-md)',
                            transform: 'rotate(6deg)',
                        }}
                    >
                        Next up
                    </div>
                </div>
            </div>
        </section>
    );
}

// ---------- Coming up ----------

function UpcomingCard({ film }: { film: ScreeningData }) {
    const metaParts = [film.director, film.year, film.runtime ? `${film.runtime} min` : null, film.certificate ? `cert ${film.certificate}` : null].filter(Boolean);

    return (
        <div className="eatm-upcoming-card">
            <PosterPlaceholder film={film} />
            <div style={{ padding: '20px 22px 24px' }}>
                <div style={{ display: 'flex', gap: 10, alignItems: 'baseline', marginBottom: 6 }}>
                    <span
                        style={{
                            fontFamily: 'var(--font-display)',
                            fontWeight: 800,
                            fontSize: 28,
                            color: 'var(--plum-700)',
                            lineHeight: 1,
                        }}
                    >
                        {film.dateShort.num}
                    </span>
                    <span
                        style={{
                            fontFamily: 'var(--font-ui)',
                            fontSize: 13,
                            fontWeight: 700,
                            letterSpacing: '0.16em',
                            textTransform: 'uppercase',
                            color: 'var(--plum-600)',
                        }}
                    >
                        {film.dateShort.day} · {film.dateShort.mon} · {film.time}
                        {film.cancelled && ' · Cancelled'}
                    </span>
                </div>
                <div
                    style={{
                        fontFamily: 'var(--font-display)',
                        fontWeight: 700,
                        fontSize: 22,
                        lineHeight: 1.15,
                        color: 'var(--ink-900)',
                    }}
                >
                    {film.title ?? 'TBA'}
                </div>
                {metaParts.length > 0 && (
                    <div
                        style={{
                            fontFamily: 'var(--font-display)',
                            fontStyle: 'italic',
                            fontSize: 15,
                            color: 'var(--ink-500)',
                            marginTop: 4,
                        }}
                    >
                        {metaParts.join(' · ')}
                    </div>
                )}
                {film.synopsis && (
                    <p style={{ fontSize: 15, lineHeight: 1.5, color: 'var(--ink-700)', margin: '12px 0 0' }}>
                        {film.synopsis}
                    </p>
                )}
            </div>
        </div>
    );
}

function ComingUpSection({ upcomingFilms }: { upcomingFilms: ScreeningData[] }) {
    return (
        <section id="whatson" aria-labelledby="comingup-heading" style={{ background: 'var(--cream-50)' }}>
            <div className="eatm-container" style={{ padding: 'clamp(56px, 8vw, 96px) var(--gutter)' }}>
                <SectionHeader
                    eyebrow="Coming up"
                    title="The rest of 2026."
                    sub="One carefully chosen film a month, on a Friday. Doors open half an hour before the film starts."
                />
                {upcomingFilms.length > 0 ? (
                    <div
                        className="eatm-stack-mobile"
                        style={{ display: 'grid', gridTemplateColumns: 'repeat(3, 1fr)', gap: 'var(--s-5)' }}
                    >
                        {upcomingFilms.map((f) => (
                            <UpcomingCard key={f.id} film={f} />
                        ))}
                    </div>
                ) : (
                    <p style={{ fontSize: 17, color: 'var(--ink-500)', marginTop: 0 }}>
                        More screenings coming soon — follow us on social media for announcements.
                    </p>
                )}
            </div>
        </section>
    );
}

// ---------- Find us ----------

function FindUsSection() {
    return (
        <section
            id="find"
            aria-labelledby="find-heading"
            style={{
                background: 'var(--cream-100)',
                borderTop: '1px solid var(--eatm-border)',
                borderBottom: '1px solid var(--eatm-border)',
            }}
        >
            <div
                className="eatm-container eatm-stack-mobile"
                style={{
                    padding: 'clamp(48px, 7vw, 88px) var(--gutter)',
                    display: 'grid',
                    gridTemplateColumns: '1fr 1fr',
                    gap: 'var(--s-7)',
                    alignItems: 'center',
                }}
            >
                <div>
                    <SectionHeader eyebrow="How to find us" title="In the heart of Epping." />
                    <ul style={{ listStyle: 'none', padding: 0, margin: 0, display: 'grid', gap: 18, fontSize: 17 }}>
                        {[
                            {
                                icon: <MapPin size={22} color="var(--plum-600)" />,
                                head: 'Epping Community Centre',
                                body: "St John's Road, Epping CM16 5DN",
                            },
                            {
                                icon: <TrainFront size={22} color="var(--plum-600)" />,
                                head: 'By tube',
                                body: "Epping (Central line) — about 12 minutes' walk",
                            },
                            {
                                icon: <CircleParking size={22} color="var(--plum-600)" />,
                                head: 'By car',
                                body: "Free parking after 6pm at Bakers Lane car park, 3 minutes' walk",
                            },
                            {
                                icon: <Accessibility size={22} color="var(--plum-600)" />,
                                head: 'Step-free access',
                                body: 'Level entry, accessible WC, hearing loop available',
                            },
                        ].map((item, i) => (
                            <li key={i} style={{ display: 'flex', gap: 14 }}>
                                {item.icon}
                                <div>
                                    <strong style={{ display: 'block', color: 'var(--ink-900)' }}>{item.head}</strong>
                                    <span style={{ color: 'var(--ink-700)' }}>{item.body}</span>
                                </div>
                            </li>
                        ))}
                    </ul>
                </div>

                <div
                    role="img"
                    aria-label="Map showing Epping Community Centre on St John's Road"
                    style={{
                        aspectRatio: '4 / 3',
                        borderRadius: 'var(--r-lg)',
                        overflow: 'hidden',
                        background: 'linear-gradient(135deg, #ebdfc4 0%, #f5ecd9 100%)',
                        border: '1px solid var(--eatm-border-strong)',
                        boxShadow: 'var(--shadow-md)',
                    }}
                >
                    <svg viewBox="0 0 400 300" style={{ width: '100%', height: '100%', display: 'block' }}>
                        <g stroke="#d8c7a3" strokeWidth="14" fill="none" strokeLinecap="round">
                            <path d="M -10 80 L 410 100" />
                            <path d="M 60 -10 L 90 310" />
                            <path d="M 280 -10 L 250 310" />
                            <path d="M -10 220 L 410 200" />
                        </g>
                        <g stroke="#fbf6ec" strokeWidth="2" fill="none" strokeDasharray="6 6">
                            <path d="M -10 80 L 410 100" />
                            <path d="M 60 -10 L 90 310" />
                            <path d="M 280 -10 L 250 310" />
                            <path d="M -10 220 L 410 200" />
                        </g>
                        <rect x="300" y="120" width="120" height="80" fill="#b9c79f" opacity="0.55" />
                        <text
                            x="360"
                            y="165"
                            textAnchor="middle"
                            fontFamily="Source Sans 3"
                            fontSize="11"
                            fill="#5e6f4d"
                            fontStyle="italic"
                        >
                            Epping Forest
                        </text>
                        <rect x="120" y="120" width="80" height="40" fill="#e3d0bd" stroke="#c3ad7b" />
                        <rect x="120" y="170" width="40" height="40" fill="#e3d0bd" stroke="#c3ad7b" />
                        <g transform="translate(180,140)">
                            <circle r="32" fill="rgba(107,36,80,.15)" />
                            <circle r="20" fill="rgba(107,36,80,.25)" />
                            <path
                                d="M0 -20 C 10 -20 16 -12 16 -4 C 16 8 0 22 0 22 C 0 22 -16 8 -16 -4 C -16 -12 -10 -20 0 -20 Z"
                                fill="var(--plum-700)"
                            />
                            <circle r="5" cy="-4" fill="var(--marquee-500)" />
                        </g>
                        <text
                            x="180"
                            y="190"
                            textAnchor="middle"
                            fontFamily="Libre Baskerville"
                            fontSize="13"
                            fill="var(--plum-800)"
                            fontWeight="700"
                        >
                            Epping Community Centre
                        </text>
                        <text
                            x="180"
                            y="208"
                            textAnchor="middle"
                            fontFamily="Source Sans 3"
                            fontSize="10"
                            fill="var(--ink-700)"
                            fontStyle="italic"
                        >
                            St John's Road
                        </text>
                    </svg>
                </div>
            </div>
        </section>
    );
}

// ---------- Volunteer ----------

function RoleCard({ role }: { role: VolunteerRole }) {
    return (
        <article
            style={{
                background: 'rgba(245,236,217,0.04)',
                border: role.urgent ? '1.5px solid var(--marquee-500)' : '1px solid rgba(245,236,217,.18)',
                borderRadius: 'var(--r-md)',
                padding: '22px 22px 24px',
                position: 'relative',
                display: 'flex',
                flexDirection: 'column',
                gap: 12,
            }}
        >
            {role.urgent && (
                <span
                    style={{
                        position: 'absolute',
                        top: -10,
                        right: 16,
                        background: 'var(--marquee-500)',
                        color: 'var(--plum-900)',
                        padding: '4px 12px',
                        borderRadius: 999,
                        fontFamily: 'var(--font-ui)',
                        fontSize: 11,
                        fontWeight: 700,
                        letterSpacing: '0.14em',
                        textTransform: 'uppercase',
                    }}
                >
                    {role.need}
                </span>
            )}
            <div style={{ display: 'flex', alignItems: 'center', gap: 12 }}>
                <span
                    style={{
                        width: 44,
                        height: 44,
                        borderRadius: 999,
                        background: 'rgba(244,184,82,.14)',
                        display: 'grid',
                        placeItems: 'center',
                        flexShrink: 0,
                    }}
                >
                    <RoleIcon name={role.icon} />
                </span>
                <div>
                    <h3
                        style={{
                            fontFamily: 'var(--font-display)',
                            fontWeight: 700,
                            fontSize: 20,
                            color: 'var(--cream-50)',
                            margin: 0,
                            lineHeight: 1.15,
                        }}
                    >
                        {role.title}
                    </h3>
                    {!role.urgent && (
                        <div
                            style={{
                                fontFamily: 'var(--font-ui)',
                                fontSize: 12,
                                fontWeight: 600,
                                letterSpacing: '0.12em',
                                textTransform: 'uppercase',
                                color: 'rgba(244,184,82,.85)',
                                marginTop: 2,
                            }}
                        >
                            {role.need}
                        </div>
                    )}
                </div>
            </div>
            <p style={{ fontSize: 15, lineHeight: 1.45, color: 'rgba(245,236,217,.82)', margin: 0 }}>{role.blurb}</p>
            <div
                style={{ borderTop: '1px dashed rgba(245,236,217,.2)', paddingTop: 12, marginTop: 4, display: 'grid', gap: 8 }}
            >
                <div style={{ display: 'flex', alignItems: 'flex-start', gap: 8, fontSize: 13.5, color: 'rgba(245,236,217,.85)' }}>
                    <Clock size={15} color="rgba(244,184,82,.85)" style={{ marginTop: 2, flexShrink: 0 }} />
                    <span>
                        <strong style={{ color: 'var(--cream-50)', fontWeight: 600 }}>Commitment:</strong>{' '}
                        {role.commit}
                    </span>
                </div>
                <div style={{ display: 'flex', alignItems: 'flex-start', gap: 8, fontSize: 13.5, color: 'rgba(245,236,217,.85)' }}>
                    <Sparkles size={15} color="rgba(244,184,82,.85)" style={{ marginTop: 2, flexShrink: 0 }} />
                    <div>
                        <strong style={{ color: 'var(--cream-50)', fontWeight: 600 }}>Skills:</strong>
                        <ul style={{ listStyle: 'none', padding: 0, margin: '4px 0 0', display: 'grid', gap: 2 }}>
                            {role.skills.map((s, i) => (
                                <li key={i} style={{ display: 'flex', gap: 6 }}>
                                    <span style={{ color: 'var(--marquee-500)' }}>·</span>
                                    <span>{s}</span>
                                </li>
                            ))}
                        </ul>
                    </div>
                </div>
            </div>
            <a
                href={`mailto:volunteer@eppingatthemovies.com?subject=Volunteering: ${encodeURIComponent(role.title)}`}
                style={{
                    marginTop: 4,
                    fontFamily: 'var(--font-ui)',
                    fontWeight: 600,
                    fontSize: 14,
                    color: 'var(--marquee-500)',
                    textDecoration: 'none',
                    display: 'inline-flex',
                    alignItems: 'center',
                    gap: 6,
                    alignSelf: 'flex-start',
                }}
            >
                I'm interested <ArrowRight size={14} color="var(--marquee-500)" />
            </a>
        </article>
    );
}

function VolunteerSection() {
    return (
        <section
            id="volunteer"
            aria-labelledby="vol-heading"
            style={{ background: 'var(--plum-800)', color: 'var(--cream-50)', position: 'relative', overflow: 'hidden' }}
        >
            <AwningBand height={8} />
            <div className="eatm-container" style={{ padding: 'clamp(56px, 8vw, 96px) var(--gutter)' }}>
                <div
                    className="eatm-stack-mobile"
                    style={{
                        display: 'grid',
                        gridTemplateColumns: '1.1fr 1fr',
                        gap: 'var(--s-7)',
                        alignItems: 'end',
                        marginBottom: 'var(--s-7)',
                    }}
                >
                    <div>
                        <div className="eatm-eyebrow" style={{ color: 'var(--marquee-500)' }}>
                            Run by neighbours · join us
                        </div>
                        <h2
                            id="vol-heading"
                            style={{
                                fontFamily: 'var(--font-display)',
                                fontWeight: 700,
                                fontSize: 'clamp(2rem, 4.5vw, 3.2rem)',
                                lineHeight: 1.05,
                                letterSpacing: '-0.02em',
                                color: 'var(--cream-50)',
                                margin: '10px 0 16px',
                            }}
                        >
                            We need a hand with these.
                        </h2>
                        <p
                            style={{
                                fontSize: 19,
                                lineHeight: 1.55,
                                color: 'rgba(245,236,217,.88)',
                                maxWidth: '55ch',
                                margin: 0,
                            }}
                        >
                            Every screening is put on by volunteers who love film. Here's where we're short-handed
                            right now — pick one that suits, or get in touch and we'll find the right fit.
                        </p>
                    </div>
                    <div style={{ display: 'flex', flexWrap: 'wrap', gap: 12, justifyContent: 'flex-end' }}>
                        <a href="mailto:volunteer@eppingatthemovies.com" className="eatm-btn eatm-btn-marquee">
                            <Mail size={18} /> Email us
                        </a>
                        <a
                            href="tel:+441234567890"
                            className="eatm-btn eatm-btn-ghost"
                            style={{ color: 'var(--cream-50)', borderColor: 'rgba(245,236,217,.4)' }}
                        >
                            <Phone size={18} /> Or call
                        </a>
                    </div>
                </div>

                <div
                    className="eatm-stack-mobile"
                    style={{ display: 'grid', gridTemplateColumns: 'repeat(3, 1fr)', gap: 18 }}
                >
                    {VOLUNTEER_ROLES.map((r) => (
                        <RoleCard key={r.id} role={r} />
                    ))}
                </div>

                <div
                    className="eatm-stack-mobile"
                    style={{
                        marginTop: 'var(--s-8)',
                        background: 'rgba(245,236,217,0.06)',
                        border: '1.5px dashed rgba(244,184,82,.45)',
                        borderRadius: 'var(--r-lg)',
                        padding: '28px 32px',
                        display: 'grid',
                        gridTemplateColumns: 'auto 1fr auto',
                        gap: 'var(--s-6)',
                        alignItems: 'center',
                    }}
                >
                    <Quote size={32} color="var(--marquee-500)" />
                    <p
                        style={{
                            fontFamily: 'var(--font-display)',
                            fontStyle: 'italic',
                            fontSize: 20,
                            lineHeight: 1.4,
                            color: 'var(--cream-50)',
                            margin: 0,
                        }}
                    >
                        "I came along to one screening, stayed for the chat, and ended up running the door for two
                        years. Best Friday of the month, every month."
                        <span
                            style={{
                                display: 'block',
                                fontFamily: 'var(--font-ui)',
                                fontStyle: 'normal',
                                fontWeight: 600,
                                color: 'var(--marquee-500)',
                                fontSize: 14,
                                marginTop: 8,
                            }}
                        >
                            Margaret · volunteer since 2019
                        </span>
                    </p>
                    <div style={{ display: 'grid', gridTemplateColumns: 'repeat(3, auto)', gap: 24, textAlign: 'center' }}>
                        {[
                            ['35+', 'volunteers'],
                            ['2017', 'founded'],
                            ['100%', 'not-for-profit'],
                        ].map(([n, l]) => (
                            <div key={l}>
                                <div
                                    style={{
                                        fontFamily: 'var(--font-display)',
                                        fontWeight: 800,
                                        fontSize: 26,
                                        color: 'var(--marquee-500)',
                                        lineHeight: 1,
                                    }}
                                >
                                    {n}
                                </div>
                                <div
                                    style={{
                                        fontFamily: 'var(--font-ui)',
                                        fontSize: 11,
                                        fontWeight: 600,
                                        letterSpacing: '0.16em',
                                        textTransform: 'uppercase',
                                        color: 'rgba(245,236,217,.7)',
                                        marginTop: 6,
                                    }}
                                >
                                    {l}
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </div>
        </section>
    );
}

// ---------- Sponsors ----------

function SponsorCard({ sponsor }: { sponsor: Sponsor }) {
    return (
        <div
            style={{
                padding: '28px 24px',
                background: 'var(--eatm-surface)',
                border: '1px solid var(--eatm-border)',
                borderRadius: 'var(--r-md)',
                boxShadow: 'var(--shadow-xs)',
                display: 'grid',
                placeItems: 'center',
                minHeight: 120,
                textAlign: 'center',
            }}
        >
            <div
                style={{
                    fontFamily: 'var(--font-display)',
                    fontWeight: 700,
                    fontSize: 22,
                    color: 'var(--plum-700)',
                    lineHeight: 1.15,
                }}
            >
                {sponsor.name}
            </div>
            {sponsor.role && (
                <div
                    style={{
                        fontFamily: 'var(--font-ui)',
                        fontSize: 12,
                        fontWeight: 600,
                        letterSpacing: '0.16em',
                        textTransform: 'uppercase',
                        color: 'var(--ink-500)',
                        marginTop: 8,
                    }}
                >
                    {sponsor.role}
                </div>
            )}
        </div>
    );
}

function SponsorsSection() {
    return (
        <section id="sponsors" aria-labelledby="sponsors-heading" style={{ background: 'var(--cream-50)' }}>
            <div
                className="eatm-container"
                style={{ padding: 'clamp(48px, 6vw, 80px) var(--gutter)', textAlign: 'center' }}
            >
                <div className="eatm-eyebrow" style={{ color: 'var(--plum-600)' }}>
                    Generously supported by
                </div>
                <h2
                    id="sponsors-heading"
                    style={{
                        fontFamily: 'var(--font-display)',
                        fontWeight: 700,
                        fontSize: 'clamp(1.6rem, 3vw, 2.2rem)',
                        color: 'var(--plum-800)',
                        margin: '8px 0 6px',
                    }}
                >
                    The friends who keep the projector running.
                </h2>
                <p style={{ color: 'var(--ink-700)', maxWidth: 580, margin: '0 auto 36px', fontSize: 17 }}>
                    Every screening is supported by local businesses and the Town Council. Our thanks to:
                </p>
                <div
                    className="eatm-stack-mobile"
                    style={{
                        display: 'grid',
                        gridTemplateColumns: 'repeat(3, 1fr)',
                        gap: 20,
                        maxWidth: 900,
                        margin: '0 auto',
                    }}
                >
                    {SPONSORS.map((s) => (
                        <SponsorCard key={s.name} sponsor={s} />
                    ))}
                </div>
                <div style={{ marginTop: 32, fontSize: 15, color: 'var(--ink-500)' }}>
                    Want to support EATM?{' '}
                    <a
                        href="mailto:supporters@eppingatthemovies.com"
                        style={{ color: 'var(--plum-600)', fontWeight: 600 }}
                    >
                        supporters@eppingatthemovies.com
                    </a>
                </div>
            </div>
        </section>
    );
}

// ---------- About ----------

function AboutSection() {
    return (
        <section
            id="about"
            aria-labelledby="about-heading"
            style={{
                background: 'var(--cream-100)',
                borderTop: 'var(--bw-ticket)',
                borderBottom: 'var(--bw-ticket)',
            }}
        >
            <div
                className="eatm-container"
                style={{ padding: 'clamp(56px, 8vw, 96px) var(--gutter)', textAlign: 'center', maxWidth: 820 }}
            >
                <img src="/images/tree-plum.svg" alt="" style={{ height: 64, opacity: 0.9, marginBottom: 16 }} />
                <div className="eatm-eyebrow" style={{ color: 'var(--plum-600)' }}>
                    Community cinema · since 2017
                </div>
                <p
                    style={{
                        fontFamily: 'var(--font-display)',
                        fontStyle: 'italic',
                        fontSize: 'clamp(1.3rem, 2.5vw, 1.7rem)',
                        lineHeight: 1.4,
                        color: 'var(--plum-800)',
                        margin: '16px 0 0',
                    }}
                >
                    We started Epping at the Movies because we love film and thought Epping deserved its own. Every
                    screening since has been put on by volunteers — neighbours who'd rather be setting out chairs and
                    pouring wine than doing almost anything else on a Friday evening.
                </p>
            </div>
        </section>
    );
}

// ---------- Social ----------

function SocialTile({ post }: { post: SocialPost }) {
    const bg =
        post.tone === 'yellow'
            ? 'linear-gradient(155deg, var(--marquee-400), var(--marquee-600))'
            : post.tone === 'plum'
              ? 'linear-gradient(155deg, var(--plum-600), var(--plum-800))'
              : 'linear-gradient(155deg, #c3ad7b 0%, #6b2450 100%)';
    const ink = post.tone === 'yellow' ? 'var(--plum-900)' : 'var(--cream-50)';

    return (
        <div
            style={{
                aspectRatio: '1 / 1',
                borderRadius: 'var(--r-md)',
                background: bg,
                color: ink,
                padding: 18,
                display: 'flex',
                flexDirection: 'column',
                justifyContent: 'space-between',
                boxShadow: 'var(--shadow-sm)',
                overflow: 'hidden',
            }}
        >
            {post.type === 'quote' ? <Quote size={20} color={ink} /> : <Camera size={20} color={ink} />}
            <div>
                <div
                    style={{
                        fontFamily: post.type === 'quote' ? 'var(--font-display)' : 'var(--font-body)',
                        fontStyle: post.type === 'quote' ? 'italic' : 'normal',
                        fontSize: post.type === 'quote' ? 17 : 14,
                        lineHeight: 1.35,
                        fontWeight: post.type === 'quote' ? 400 : 500,
                    }}
                >
                    {post.caption}
                </div>
                <div
                    style={{
                        fontFamily: 'var(--font-ui)',
                        fontSize: 11,
                        fontWeight: 600,
                        letterSpacing: '0.16em',
                        textTransform: 'uppercase',
                        opacity: 0.75,
                        marginTop: 8,
                    }}
                >
                    {post.date}
                </div>
            </div>
        </div>
    );
}

function SocialSection() {
    return (
        <section aria-labelledby="social-heading" style={{ background: 'var(--cream-50)' }}>
            <div className="eatm-container" style={{ padding: 'clamp(48px, 7vw, 80px) var(--gutter)' }}>
                <SectionHeader
                    eyebrow="From our Instagram"
                    title="See you in the foyer."
                    action={
                        <a
                            href="https://instagram.com"
                            target="_blank"
                            rel="noopener"
                            style={{
                                fontFamily: 'var(--font-ui)',
                                fontWeight: 600,
                                fontSize: 16,
                                color: 'var(--plum-600)',
                                textDecoration: 'none',
                                display: 'inline-flex',
                                alignItems: 'center',
                                gap: 6,
                            }}
                        >
                            <Camera size={18} /> @eppingatthemovies
                        </a>
                    }
                />
                <div
                    className="eatm-stack-mobile"
                    style={{ display: 'grid', gridTemplateColumns: 'repeat(4, 1fr)', gap: 16 }}
                >
                    {SOCIAL_POSTS.map((p, i) => (
                        <SocialTile key={i} post={p} />
                    ))}
                </div>
            </div>
        </section>
    );
}

// ---------- Newsletter ----------

function NewsletterBand() {
    const [email, setEmail] = useState('');
    const [submitted, setSubmitted] = useState(false);

    function handleSubmit(e: FormEvent) {
        e.preventDefault();

        if (email.includes('@')) {
            setSubmitted(true);
        }
    }

    return (
        <section
            id="newsletter"
            aria-labelledby="news-heading"
            style={{ background: 'var(--plum-900)', color: 'var(--cream-50)', position: 'relative', overflow: 'hidden' }}
        >
            <AwningBand height={8} />
            <div
                className="eatm-container"
                style={{ padding: 'clamp(56px, 8vw, 96px) var(--gutter)', textAlign: 'center' }}
            >
                <BulbRow count={7} />
                <div
                    style={{
                        fontFamily: 'var(--font-marquee)',
                        color: 'var(--marquee-500)',
                        fontSize: 'clamp(1.2rem, 2.6vw, 1.8rem)',
                        letterSpacing: '0.06em',
                        marginTop: 8,
                    }}
                >
                    One email a month!
                </div>
                <h2
                    id="news-heading"
                    style={{
                        fontFamily: 'var(--font-display)',
                        fontWeight: 700,
                        fontSize: 'clamp(2rem, 4.5vw, 3.2rem)',
                        lineHeight: 1.05,
                        letterSpacing: '-0.02em',
                        color: 'var(--cream-50)',
                        margin: '12px 0 14px',
                    }}
                >
                    Never miss a screening.
                </h2>
                <p
                    style={{
                        fontSize: 18,
                        lineHeight: 1.5,
                        color: 'rgba(245,236,217,.85)',
                        maxWidth: 560,
                        margin: '0 auto 28px',
                    }}
                >
                    Each month's film, special events and who's pouring at the bar — straight to your inbox a couple
                    of weeks before. No spam, ever. Unsubscribe whenever.
                </p>

                {submitted ? (
                    <div
                        role="status"
                        style={{
                            maxWidth: 520,
                            margin: '0 auto',
                            padding: '20px 24px',
                            background: 'rgba(244,184,82,.12)',
                            border: '1.5px solid var(--marquee-500)',
                            borderRadius: 'var(--r-md)',
                            color: 'var(--cream-50)',
                            fontSize: 17,
                            display: 'flex',
                            alignItems: 'center',
                            gap: 10,
                            justifyContent: 'center',
                        }}
                    >
                        <CheckCircle size={22} color="var(--marquee-500)" />
                        Thanks — see you at the next screening. Look out for an email a couple of weeks before.
                    </div>
                ) : (
                    <form
                        onSubmit={handleSubmit}
                        style={{ display: 'flex', gap: 10, maxWidth: 520, margin: '0 auto', flexWrap: 'wrap' }}
                    >
                        <label htmlFor="news-email" className="sr-only">
                            Email address
                        </label>
                        <input
                            id="news-email"
                            type="email"
                            required
                            value={email}
                            onChange={(e) => setEmail(e.target.value)}
                            placeholder="you@example.com"
                            style={{
                                flex: '1 1 220px',
                                minHeight: 52,
                                padding: '12px 18px',
                                borderRadius: 999,
                                border: '1.5px solid rgba(245,236,217,.3)',
                                background: 'rgba(0,0,0,.25)',
                                color: 'var(--cream-50)',
                                fontFamily: 'var(--font-body)',
                                fontSize: 17,
                                outline: 'none',
                            }}
                        />
                        <button
                            type="submit"
                            className="eatm-btn eatm-btn-marquee"
                            style={{ boxShadow: 'var(--glow-marquee)' }}
                        >
                            <Mail size={18} /> Sign me up
                        </button>
                    </form>
                )}

                <BulbRow count={7} />
            </div>
        </section>
    );
}

// ---------- Footer ----------

function SiteFooter() {
    return (
        <footer
            style={{
                background: 'var(--plum-900)',
                color: 'var(--cream-100)',
                borderTop: '1px solid rgba(245,236,217,.10)',
            }}
        >
            <div
                className="eatm-container eatm-stack-mobile"
                style={{
                    padding: 'clamp(40px, 6vw, 72px) var(--gutter)',
                    display: 'grid',
                    gridTemplateColumns: '1.4fr 1fr 1fr',
                    gap: 'var(--s-7)',
                }}
            >
                <div>
                    <div style={{ display: 'flex', alignItems: 'center', gap: 14 }}>
                        <img src="/images/tree-cream.svg" alt="" style={{ height: 60, opacity: 0.95 }} />
                        <div>
                            <div
                                style={{
                                    fontFamily: 'var(--font-display)',
                                    fontWeight: 700,
                                    fontSize: 24,
                                    color: 'var(--cream-50)',
                                    lineHeight: 1.05,
                                }}
                            >
                                Epping{' '}
                                <span style={{ fontStyle: 'italic', fontWeight: 400, color: 'var(--marquee-500)' }}>
                                    at the
                                </span>{' '}
                                Movies
                            </div>
                            <div
                                style={{
                                    fontFamily: 'var(--font-ui)',
                                    fontSize: 11,
                                    fontWeight: 600,
                                    letterSpacing: '0.22em',
                                    textTransform: 'uppercase',
                                    color: 'var(--marquee-500)',
                                    marginTop: 6,
                                }}
                            >
                                Since 2017
                            </div>
                        </div>
                    </div>
                    <p style={{ marginTop: 22, color: '#d9c7b5', maxWidth: 360, fontSize: 16 }}>
                        A not-for-profit cinema run by volunteers, right in the heart of Epping. Come for the film,
                        stay for the chat.
                    </p>
                    <div style={{ display: 'flex', gap: 10, marginTop: 18 }}>
                        {(
                            [
                                ['camera', 'Instagram', 'https://instagram.com'],
                                ['thumbs-up', 'Facebook', 'https://facebook.com'],
                                ['mail', 'Email', 'mailto:info@eppingatthemovies.com'],
                            ] as const
                        ).map(([icon, label, href]) => (
                            <a
                                key={icon}
                                href={href}
                                aria-label={label}
                                style={{
                                    width: 44,
                                    height: 44,
                                    borderRadius: 999,
                                    border: '1.5px solid rgba(245,236,217,.24)',
                                    display: 'grid',
                                    placeItems: 'center',
                                    color: 'var(--cream-50)',
                                    textDecoration: 'none',
                                }}
                            >
                                {icon === 'camera' && <Camera size={20} color="var(--cream-50)" />}
                                {icon === 'thumbs-up' && <ThumbsUp size={20} color="var(--cream-50)" />}
                                {icon === 'mail' && <Mail size={20} color="var(--cream-50)" />}
                            </a>
                        ))}
                    </div>
                </div>

                <div>
                    <div className="eatm-eyebrow" style={{ color: 'var(--marquee-500)' }}>
                        Find us
                    </div>
                    <p style={{ color: '#d9c7b5', marginTop: 10, fontSize: 16 }}>
                        Epping Community Centre
                        <br />
                        St John's Road
                        <br />
                        Epping CM16 5DN
                    </p>
                    <p style={{ marginTop: 10 }}>
                        <a href="mailto:info@eppingatthemovies.com" style={{ color: 'var(--marquee-400)' }}>
                            info@eppingatthemovies.com
                        </a>
                    </p>
                </div>

                <div>
                    <div className="eatm-eyebrow" style={{ color: 'var(--marquee-500)' }}>
                        Quick links
                    </div>
                    <ul
                        style={{ listStyle: 'none', padding: 0, margin: '10px 0 0', display: 'grid', gap: 8, fontSize: 16 }}
                    >
                        {[
                            ["What's on", '#whatson'],
                            ['Volunteer', '#volunteer'],
                            ['Sponsors', '#sponsors'],
                            ['Newsletter', '#newsletter'],
                            ['About', '#about'],
                        ].map(([label, href]) => (
                            <li key={href}>
                                <a href={href} style={{ color: '#d9c7b5', textDecoration: 'none' }}>
                                    {label}
                                </a>
                            </li>
                        ))}
                    </ul>
                </div>
            </div>
            <div
                style={{
                    borderTop: '1px solid rgba(245,236,217,.12)',
                    padding: '16px var(--gutter)',
                    textAlign: 'center',
                    fontSize: 14,
                    color: '#9a8777',
                }}
            >
                © 2026 Epping at the Movies · A not-for-profit community cinema
            </div>
        </footer>
    );
}

// ---------- Page ----------

export default function Welcome({ nextFilm, upcomingFilms }: { nextFilm: ScreeningData | null; upcomingFilms: ScreeningData[] }) {
    return (
        <>
            <Head title="Epping at the Movies — Community cinema in Epping">
                <link
                    rel="preconnect"
                    href="https://fonts.googleapis.com"
                />
                <link
                    href="https://fonts.googleapis.com/css2?family=Source+Sans+3:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,600&display=swap"
                    rel="stylesheet"
                />
            </Head>
            <div
                id="top"
                className="eatm-page"
                style={{ minHeight: '100vh', display: 'flex', flexDirection: 'column', position: 'relative' }}
            >
                {/* Paper grain overlay */}
                <div
                    aria-hidden="true"
                    style={{
                        position: 'fixed',
                        inset: 0,
                        backgroundImage: "url('/images/texture-paper.svg')",
                        backgroundSize: '320px',
                        opacity: 0.35,
                        pointerEvents: 'none',
                        mixBlendMode: 'multiply',
                        zIndex: 0,
                    }}
                />
                <div
                    style={{ position: 'relative', zIndex: 1, display: 'flex', flexDirection: 'column', flex: 1 }}
                >
                    <a
                        href="#main"
                        style={{
                            position: 'absolute',
                            top: -100,
                            left: 16,
                            background: 'var(--plum-700)',
                            color: 'var(--cream-50)',
                            padding: '12px 18px',
                            borderRadius: 6,
                            zIndex: 1000,
                            fontFamily: 'var(--font-ui)',
                            fontWeight: 600,
                            textDecoration: 'none',
                        }}
                        onFocus={(e) => (e.currentTarget.style.top = '16px')}
                        onBlur={(e) => (e.currentTarget.style.top = '-100px')}
                    >
                        Skip to main content
                    </a>
                    <SiteHeader nextFilm={nextFilm} />
                    <main id="main" style={{ flex: 1 }}>
                        <HeroPoster film={nextFilm} />
                        <ComingUpSection upcomingFilms={upcomingFilms} />
                        <FindUsSection />
                        <VolunteerSection />
                        <SponsorsSection />
                        <AboutSection />
                        <SocialSection />
                        <NewsletterBand />
                    </main>
                    <SiteFooter />
                </div>
            </div>
        </>
    );
}
