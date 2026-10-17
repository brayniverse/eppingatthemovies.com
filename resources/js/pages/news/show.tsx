import { Link } from '@inertiajs/react';
import PublicLayout from '@/components/public-layout';
import Seo from '@/components/seo';
import { index } from '@/routes/news';
import type { PostSummary } from '@/types';

export default function NewsShow({
    post,
}: {
    post: PostSummary & { content_html: string; published_at: string };
}) {
    return (
        <PublicLayout>
            <Seo
                title={post.title}
                description={
                    post.summary ??
                    `${post.title}: news from Epping at the Movies, the community cinema at Epping Town Hall.`
                }
                image={post.cover_image_url}
                type="article"
                jsonLd={{
                    '@context': 'https://schema.org',
                    '@type': 'NewsArticle',
                    headline: post.title,
                    datePublished: post.published_at,
                    ...(post.cover_image_url && {
                        image: [post.cover_image_url],
                    }),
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
                    ← All news
                </Link>
                <div
                    style={{
                        marginTop: 24,
                        fontSize: '1rem',
                        color: 'var(--plum-600)',
                        fontWeight: 600,
                    }}
                >
                    {post.date}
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
                    {post.title}
                </h1>
                {post.cover_image_url && (
                    <img
                        src={post.cover_image_url}
                        alt=""
                        style={{
                            width: '100%',
                            borderRadius: 12,
                            marginBottom: 24,
                        }}
                    />
                )}
                <div
                    className="post-content"
                    dangerouslySetInnerHTML={{ __html: post.content_html }}
                />
            </article>
        </PublicLayout>
    );
}
