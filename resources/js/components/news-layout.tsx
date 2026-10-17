import { Link } from '@inertiajs/react';
import type { ReactNode } from 'react';
import { home } from '@/routes';
import { index } from '@/routes/news';

/**
 * Public page chrome for news, using the homepage's design tokens.
 */
export default function NewsLayout({ children }: { children: ReactNode }) {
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
                                fontSize: 20,
                            }}
                        >
                            Epping at the Movies
                        </span>
                    </Link>
                    <Link
                        href={index()}
                        style={{
                            fontFamily: 'var(--font-ui)',
                            fontWeight: 600,
                            color: 'var(--plum-600)',
                            textDecoration: 'none',
                        }}
                    >
                        News
                    </Link>
                </div>
            </header>
            <main
                className="eatm-container"
                style={{ padding: 'clamp(32px, 6vw, 64px) var(--gutter)' }}
            >
                {children}
            </main>
        </div>
    );
}
