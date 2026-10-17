import { Link } from '@inertiajs/react';
import PublicLayout from '@/components/public-layout';
import Seo from '@/components/seo';
import { show } from '@/routes/news';
import type { Paginated, PostSummary } from '@/types';

export default function NewsIndex({
    posts,
}: {
    posts: Paginated<PostSummary>;
}) {
    return (
        <PublicLayout>
            <Seo
                title="News"
                description="News and announcements from Epping at the Movies, the community cinema at Epping Town Hall."
            />
            <h1
                style={{
                    fontFamily: 'var(--font-display)',
                    fontWeight: 700,
                    fontSize: 'clamp(2.2rem, 5vw, 3.4rem)',
                    margin: '0 0 32px',
                }}
            >
                News
            </h1>

            {posts.data.length === 0 ? (
                <p>No news yet. Check back soon.</p>
            ) : (
                <div style={{ display: 'grid', gap: 32, maxWidth: 760 }}>
                    {posts.data.map((post) => (
                        <article
                            key={post.slug}
                            style={{ display: 'grid', gap: 8 }}
                        >
                            {post.cover_image_url && (
                                <Link href={show(post.slug)}>
                                    <img
                                        src={post.cover_image_url}
                                        alt=""
                                        style={{
                                            width: '100%',
                                            aspectRatio: '16 / 9',
                                            objectFit: 'cover',
                                            borderRadius: 12,
                                        }}
                                    />
                                </Link>
                            )}
                            <div
                                style={{
                                    fontSize: '1rem',
                                    color: 'var(--plum-600)',
                                    fontWeight: 600,
                                }}
                            >
                                {post.date}
                            </div>
                            <h2
                                style={{
                                    fontFamily: 'var(--font-display)',
                                    fontWeight: 700,
                                    fontSize: '1.625rem',
                                    margin: 0,
                                }}
                            >
                                <Link
                                    href={show(post.slug)}
                                    style={{
                                        color: 'inherit',
                                        textDecoration: 'underline',
                                    }}
                                >
                                    {post.title}
                                </Link>
                            </h2>
                            {post.summary && (
                                <p style={{ margin: 0 }}>{post.summary}</p>
                            )}
                        </article>
                    ))}
                </div>
            )}

            {(posts.prev_page_url || posts.next_page_url) && (
                <nav
                    style={{ display: 'flex', gap: 16, marginTop: 40 }}
                    aria-label="Pages"
                >
                    {posts.prev_page_url && (
                        <Link href={posts.prev_page_url}>Newer posts</Link>
                    )}
                    {posts.next_page_url && (
                        <Link href={posts.next_page_url}>Older posts</Link>
                    )}
                </nav>
            )}
        </PublicLayout>
    );
}
