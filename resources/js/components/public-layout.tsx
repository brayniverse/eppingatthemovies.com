import { Link, usePage } from '@inertiajs/react';
import type { ReactNode } from 'react';
import { about, dashboard, faq, home, visit, whatsOn } from '@/routes';
import { index as filmsIndex } from '@/routes/films';
import { index as newsIndex } from '@/routes/news';
import { index as newsletterIndex } from '@/routes/newsletter';
import { create as sponsorCreate } from '@/routes/sponsor';
import { create as volunteerCreate } from '@/routes/volunteer';

const headerLinks = [
    ["What's on", whatsOn()],
    ['News', newsIndex()],
    ['Newsletter', newsletterIndex()],
    ['Visit', visit()],
    ['Volunteer', volunteerCreate()],
    ['My bookings', dashboard()],
] as const;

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
 * Whether the visitor is on the page a link points to, or a page beneath it.
 */
function isCurrent(currentPath: string, href: string): boolean {
    const linkPath = new URL(href, 'http://localhost').pathname;

    return currentPath === linkPath || currentPath.startsWith(`${linkPath}/`);
}

/**
 * Chrome for public pages other than the homepage, using the homepage's design tokens.
 */
export default function PublicLayout({ children }: { children: ReactNode }) {
    const currentPath = usePage().url.split('?')[0];

    return (
        <div
            className="eatm-page"
            style={{
                minHeight: '100vh',
                background: 'var(--cream-50)',
                color: 'var(--ink-900)',
            }}
        >
            <a href="#main" className="eatm-skip-link">
                Skip to main content
            </a>
            <header style={{ borderBottom: '1px solid rgba(0,0,0,.08)' }}>
                <div
                    className="eatm-container"
                    style={{
                        display: 'flex',
                        alignItems: 'center',
                        justifyContent: 'space-between',
                        flexWrap: 'wrap',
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
                            minHeight: 44,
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
                        aria-label="Main"
                        style={{
                            display: 'flex',
                            flexWrap: 'wrap',
                            gap: '0 20px',
                        }}
                    >
                        {headerLinks.map(([label, href]) => (
                            <Link
                                key={label}
                                href={href}
                                className="eatm-nav-link"
                                aria-current={
                                    isCurrent(currentPath, href.url)
                                        ? 'page'
                                        : undefined
                                }
                            >
                                {label}
                            </Link>
                        ))}
                    </nav>
                </div>
            </header>
            <main
                id="main"
                tabIndex={-1}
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
                        gap: '0 24px',
                        padding: '24px var(--gutter)',
                    }}
                >
                    {footerLinks.map(([label, href]) => (
                        <Link
                            key={label}
                            href={href}
                            className="eatm-nav-link"
                            aria-current={
                                isCurrent(currentPath, href.url)
                                    ? 'page'
                                    : undefined
                            }
                        >
                            {label}
                        </Link>
                    ))}
                </nav>
            </footer>
        </div>
    );
}
