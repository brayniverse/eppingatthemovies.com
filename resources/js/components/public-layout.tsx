import { Link } from '@inertiajs/react';
import type { ReactNode } from 'react';
import { about, dashboard, faq, home, visit, whatsOn } from '@/routes';
import { index as filmsIndex } from '@/routes/films';
import { index as newsIndex } from '@/routes/news';
import { index as newsletterIndex } from '@/routes/newsletter';
import { create as sponsorCreate } from '@/routes/sponsor';
import { create as volunteerCreate } from '@/routes/volunteer';

const navLinkStyle = {
    fontFamily: 'var(--font-ui)',
    fontWeight: 600,
    color: 'var(--plum-600)',
    textDecoration: 'none',
};

const footerLinks = [
    ['About', about()],
    ['FAQ', faq()],
    ['Visit', visit()],
    ["Films we've shown", filmsIndex()],
    ['Volunteer', volunteerCreate()],
    ['Sponsor us', sponsorCreate()],
    ['News', newsIndex()],
    ['Newsletter', newsletterIndex()],
] as const;

/**
 * Chrome for public pages other than the homepage, using the homepage's design tokens.
 */
export default function PublicLayout({ children }: { children: ReactNode }) {
    return (
        <div
            className="eatm-page"
            style={{
                minHeight: '100vh',
                background: 'var(--cream-50)',
                color: 'var(--ink-900)',
            }}
        >
            <header style={{ borderBottom: '1px solid rgba(0,0,0,.08)' }}>
                <div
                    className="eatm-container"
                    style={{
                        display: 'flex',
                        alignItems: 'center',
                        justifyContent: 'space-between',
                        gap: 16,
                        padding: '16px var(--gutter)',
                    }}
                >
                    <Link
                        href={home()}
                        style={{
                            display: 'flex',
                            alignItems: 'center',
                            gap: 12,
                            textDecoration: 'none',
                            color: 'inherit',
                        }}
                    >
                        <img
                            src="/images/tree-plum.svg"
                            alt=""
                            style={{ height: 40 }}
                        />
                        <span
                            style={{
                                fontFamily: 'var(--font-display)',
                                fontWeight: 700,
                                fontSize: '1.25rem',
                            }}
                        >
                            Epping at the Movies
                        </span>
                    </Link>
                    <nav
                        style={{
                            display: 'flex',
                            flexWrap: 'wrap',
                            gap: '8px 20px',
                        }}
                    >
                        <Link href={whatsOn()} style={navLinkStyle}>
                            What's on
                        </Link>
                        <Link href={newsIndex()} style={navLinkStyle}>
                            News
                        </Link>
                        <Link href={newsletterIndex()} style={navLinkStyle}>
                            Newsletter
                        </Link>
                        <Link href={visit()} style={navLinkStyle}>
                            Visit
                        </Link>
                        <Link href={volunteerCreate()} style={navLinkStyle}>
                            Volunteer
                        </Link>
                        <Link href={dashboard()} style={navLinkStyle}>
                            My bookings
                        </Link>
                    </nav>
                </div>
            </header>
            <main
                className="eatm-container"
                style={{ padding: 'clamp(32px, 6vw, 64px) var(--gutter)' }}
            >
                {children}
            </main>
            <footer style={{ borderTop: '1px solid rgba(0,0,0,.08)' }}>
                <nav
                    aria-label="Footer"
                    className="eatm-container"
                    style={{
                        display: 'flex',
                        flexWrap: 'wrap',
                        gap: '8px 24px',
                        padding: '24px var(--gutter)',
                    }}
                >
                    {footerLinks.map(([label, href]) => (
                        <Link key={label} href={href} style={navLinkStyle}>
                            {label}
                        </Link>
                    ))}
                </nav>
            </footer>
        </div>
    );
}
