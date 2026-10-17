import { Link } from '@inertiajs/react';
import NewsletterSignupForm from '@/components/newsletter-signup-form';
import PublicLayout from '@/components/public-layout';
import Seo from '@/components/seo';
import { index } from '@/routes/newsletter';
import type { NewsletterEditionSummary } from '@/types';

export default function NewsletterShow({
    edition,
}: {
    edition: NewsletterEditionSummary & {
        content_html: string;
        sent_at: string;
    };
}) {
    return (
        <PublicLayout>
            <Seo
                title={edition.subject}
                description={
                    edition.preview_text ??
                    `${edition.subject}: the ${edition.date} newsletter from Epping at the Movies, the community cinema at Epping Town Hall.`
                }
                type="article"
                jsonLd={{
                    '@context': 'https://schema.org',
                    '@type': 'Article',
                    headline: edition.subject,
                    datePublished: edition.sent_at,
                    publisher: {
                        '@type': 'Organization',
                        name: 'Epping at the Movies',
                    },
                }}
            />
            <article style={{ maxWidth: 720 }}>
                <Link
                    href={index()}
                    style={{
                        color: 'var(--plum-600)',
                        fontWeight: 600,
                        textDecoration: 'underline',
                    }}
                >
                    ← All editions
                </Link>
                <div
                    style={{
                        marginTop: 24,
                        fontSize: '1rem',
                        color: 'var(--plum-600)',
                        fontWeight: 600,
                    }}
                >
                    Newsletter · {edition.date}
                </div>
                <h1
                    style={{
                        fontFamily: 'var(--font-display)',
                        fontWeight: 700,
                        fontSize: 'clamp(2rem, 5vw, 3rem)',
                        lineHeight: 1.1,
                        margin: '8px 0 24px',
                    }}
                >
                    {edition.subject}
                </h1>
                <div
                    className="post-content newsletter-content"
                    dangerouslySetInnerHTML={{ __html: edition.content_html }}
                />
            </article>

            <section
                aria-labelledby="newsletter-signup-heading"
                style={{
                    maxWidth: 720,
                    marginTop: 56,
                    paddingTop: 32,
                    borderTop: '1px solid rgba(0,0,0,.08)',
                }}
            >
                <h2
                    id="newsletter-signup-heading"
                    style={{
                        fontFamily: 'var(--font-display)',
                        fontWeight: 700,
                        fontSize: 'clamp(1.5rem, 3vw, 2rem)',
                        margin: '0 0 8px',
                    }}
                >
                    Get the next one in your inbox
                </h2>
                <p style={{ margin: '0 0 20px', color: 'var(--ink-700)' }}>
                    One email a month. No spam, ever. Unsubscribe whenever.
                </p>
                <div style={{ maxWidth: 520 }}>
                    <NewsletterSignupForm />
                </div>
            </section>
        </PublicLayout>
    );
}
