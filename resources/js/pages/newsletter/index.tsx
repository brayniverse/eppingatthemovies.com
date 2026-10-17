import { Link } from '@inertiajs/react';
import NewsletterSignupForm from '@/components/newsletter-signup-form';
import PublicLayout from '@/components/public-layout';
import Seo from '@/components/seo';
import { show } from '@/routes/newsletter';
import type { NewsletterEditionSummary, Paginated } from '@/types';

export default function NewsletterIndex({
    editions,
}: {
    editions: Paginated<NewsletterEditionSummary>;
}) {
    return (
        <PublicLayout>
            <Seo
                title="Newsletter"
                description="Every edition of the Epping at the Movies newsletter: each month's film, special events and news from the community cinema at Epping Town Hall."
            />
            <h1
                style={{
                    fontFamily: 'var(--font-display)',
                    fontWeight: 700,
                    fontSize: 'clamp(2.2rem, 5vw, 3.4rem)',
                    margin: '0 0 16px',
                }}
            >
                Newsletter
            </h1>
            <p
                style={{
                    fontSize: '1.1875rem',
                    lineHeight: 1.6,
                    color: 'var(--ink-700)',
                    maxWidth: '62ch',
                    margin: '0 0 24px',
                }}
            >
                One email a month with the next film, special events and who's
                pouring at the bar. Sign up below, or read past editions.
            </p>
            <div style={{ maxWidth: 520, marginBottom: 48 }}>
                <NewsletterSignupForm />
            </div>

            {editions.data.length === 0 ? (
                <p>No past editions yet. Check back soon.</p>
            ) : (
                <div style={{ display: 'grid', gap: 28, maxWidth: 760 }}>
                    {editions.data.map((edition) => (
                        <article
                            key={edition.slug}
                            style={{ display: 'grid', gap: 6 }}
                        >
                            <div
                                style={{
                                    fontSize: '1rem',
                                    color: 'var(--plum-600)',
                                    fontWeight: 600,
                                }}
                            >
                                {edition.date}
                            </div>
                            <h2
                                style={{
                                    fontFamily: 'var(--font-display)',
                                    fontWeight: 700,
                                    fontSize: '1.5rem',
                                    margin: 0,
                                }}
                            >
                                <Link
                                    href={show(edition.slug)}
                                    style={{
                                        color: 'inherit',
                                        textDecoration: 'underline',
                                    }}
                                >
                                    {edition.subject}
                                </Link>
                            </h2>
                            {edition.preview_text && (
                                <p style={{ margin: 0 }}>
                                    {edition.preview_text}
                                </p>
                            )}
                        </article>
                    ))}
                </div>
            )}

            {(editions.prev_page_url || editions.next_page_url) && (
                <nav
                    style={{ display: 'flex', gap: 16, marginTop: 40 }}
                    aria-label="Pages"
                >
                    {editions.prev_page_url && (
                        <Link href={editions.prev_page_url}>
                            Newer editions
                        </Link>
                    )}
                    {editions.next_page_url && (
                        <Link href={editions.next_page_url}>
                            Older editions
                        </Link>
                    )}
                </nav>
            )}
        </PublicLayout>
    );
}
