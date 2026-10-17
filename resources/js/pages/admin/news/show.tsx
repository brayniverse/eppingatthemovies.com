import { Head, Link } from '@inertiajs/react';
import PostController from '@/actions/App/Http/Controllers/Admin/PostController';
import PostTransitionController from '@/actions/App/Http/Controllers/Admin/PostTransitionController';
import ConfirmDelete from '@/components/admin/confirm-delete';
import PublishingHistory from '@/components/admin/publishing-history';
import type { HistoryEntry } from '@/components/admin/publishing-history';
import PublishingStatusBadge from '@/components/admin/publishing-status-badge';
import TransitionButton from '@/components/admin/transition-button';
import type { TransitionOption } from '@/components/admin/transition-button';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { edit, index } from '@/routes/admin/news';
import type { PublishingStatus } from '@/types';

type PostDetails = {
    id: number;
    title: string;
    slug: string;
    summary: string | null;
    content_html: string;
    cover_image_url: string | null;
    status: PublishingStatus;
    status_label: string;
    is_public: boolean;
    visible_after: string | null;
    public_url: string;
    author: string;
    missing_details: string[];
};

export default function ShowPost({
    post,
    history,
    transitions,
    can,
}: {
    post: PostDetails;
    history: HistoryEntry[];
    transitions: TransitionOption[];
    can: { update: boolean; delete: boolean };
}) {
    return (
        <>
            <Head title={post.title} />
            <div className="max-w-3xl space-y-10 p-4">
                <div className="flex flex-wrap items-start justify-between gap-4">
                    <div className="space-y-2">
                        <div className="flex flex-wrap items-center gap-2">
                            <PublishingStatusBadge
                                status={post.status}
                                label={post.status_label}
                            />
                            <span className="text-sm text-muted-foreground">
                                {post.is_public ? (
                                    <a
                                        href={post.public_url}
                                        className="underline underline-offset-4"
                                    >
                                        Showing on the website
                                    </a>
                                ) : post.status === 'approved' ? (
                                    `Appears on the website from ${post.visible_after}`
                                ) : (
                                    'Not on the website'
                                )}
                            </span>
                        </div>
                        <Heading
                            title={post.title}
                            description={`By ${post.author}`}
                        />
                    </div>
                    {can.update && (
                        <Button variant="secondary" asChild>
                            <Link href={edit(post.id)}>Edit</Link>
                        </Button>
                    )}
                </div>

                {post.missing_details.length > 0 && (
                    <p className="rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-200">
                        Before this can be submitted or approved, add{' '}
                        {post.missing_details.join(', ')}.
                    </p>
                )}

                {transitions.length > 0 && (
                    <div className="flex flex-wrap gap-2">
                        {transitions.map((transition) => (
                            <TransitionButton
                                key={transition.value}
                                form={PostTransitionController.store.form({
                                    post: post.id,
                                    transition: transition.value,
                                })}
                                transition={transition}
                            />
                        ))}
                    </div>
                )}

                <article className="space-y-4 rounded-xl border border-sidebar-border/70 p-6 dark:border-sidebar-border">
                    {post.cover_image_url && (
                        <img
                            src={post.cover_image_url}
                            alt=""
                            className="w-full rounded-md object-cover"
                        />
                    )}
                    {post.summary && (
                        <p className="text-lg text-muted-foreground">
                            {post.summary}
                        </p>
                    )}
                    <div
                        className="post-content"
                        dangerouslySetInnerHTML={{ __html: post.content_html }}
                    />
                </article>

                <PublishingHistory history={history} />

                {can.delete && (
                    <div className="space-y-4">
                        <Heading
                            variant="small"
                            title="Delete draft"
                            description="Remove this draft post."
                        />
                        <ConfirmDelete
                            form={PostController.destroy.form(post.id)}
                            label="Delete draft"
                            title="Delete this draft?"
                            description="It will be removed from the news list."
                        />
                    </div>
                )}
            </div>
        </>
    );
}

ShowPost.layout = {
    breadcrumbs: [{ title: 'News', href: index() }],
};
