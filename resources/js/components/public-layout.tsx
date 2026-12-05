import { Link, usePage } from '@inertiajs/react';
import type { ReactNode } from 'react';
import SiteHeader, { isCurrent } from '@/components/site-header';
import { about, faq, visit } from '@/routes';
import { index as filmsIndex } from '@/routes/films';
import { index as newsIndex } from '@/routes/news';
import { index as newsletterIndex } from '@/routes/newsletter';
import { create as sponsorCreate } from '@/routes/sponsor';
import { create as volunteerCreate } from '@/routes/volunteer';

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
            <SiteHeader />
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
