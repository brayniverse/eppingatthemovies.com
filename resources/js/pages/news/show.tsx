import { Head, Link } from '@inertiajs/react';
import PublicLayout from '@/components/public-layout';
import { index } from '@/routes/news';
import type { PostSummary } from '@/types';

export default function NewsShow({
    post,
}: {
    post: PostSummary & { content_html: string };
}) {
    return (
        <PublicLayout>
            <Head title={post.title}>
                {post.summary && (
                    <meta name="description" content={post.summary} />
                )}
            </Head>
            <article style={{ maxWidth: 720 }}>
                <Link
                    href={index()}
                    style={{
                        color: 'var(--plum-600)',
                        fontWeight: 600,
                        textDecoration: 'none',
                    }}
                >
                    ← All news
                </Link>
                <div
                    style={{
                        marginTop: 24,
                        fontSize: 14,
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
