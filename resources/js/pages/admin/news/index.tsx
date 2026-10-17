import { Head, Link } from '@inertiajs/react';
import PublishingStatusBadge from '@/components/admin/publishing-status-badge';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { cn } from '@/lib/utils';
import { create, index, show } from '@/routes/admin/news';
import type { Paginated, PublishingStatus } from '@/types';

type PostRow = {
    id: number;
    title: string;
    status: PublishingStatus;
    status_label: string;
    author: string;
    visible_after: string | null;
    updated_at: string;
};

const statusFilters: { value: PublishingStatus | null; label: string }[] = [
    { value: null, label: 'Any status' },
    { value: 'draft', label: 'Draft' },
    { value: 'in_review', label: 'In review' },
    { value: 'approved', label: 'Approved' },
];

export default function NewsIndex({
    posts,
    filters,
    canCreate,
}: {
    posts: Paginated<PostRow>;
    filters: { status: PublishingStatus | null };
    canCreate: boolean;
}) {
    return (
        <>
            <Head title="News" />
            <div className="space-y-6 p-4">
                <div className="flex flex-wrap items-start justify-between gap-4">
                    <Heading
                        title="News"
                        description="Write and schedule news posts for the website"
                    />
                    {canCreate && (
                        <Button asChild>
                            <Link href={create()}>New post</Link>
                        </Button>
                    )}
                </div>

                <nav className="flex flex-wrap gap-1" aria-label="Status">
                    {statusFilters.map((filter) => (
                        <Link
                            key={filter.label}
                            href={index({
                                query: { status: filter.value ?? undefined },
                            })}
                            className={cn(
                                'rounded-md px-3 py-1.5 text-sm font-medium',
                                filters.status === filter.value
                                    ? 'bg-muted text-foreground'
                                    : 'text-muted-foreground hover:text-foreground',
                            )}
                        >
                            {filter.label}
                        </Link>
                    ))}
                </nav>

                <div className="overflow-x-auto rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                    <table className="w-full text-left text-sm">
                        <thead className="border-b bg-muted/50 text-muted-foreground">
                            <tr>
                                <th className="px-4 py-3 font-medium">Title</th>
                                <th className="px-4 py-3 font-medium">
                                    Author
                                </th>
                                <th className="px-4 py-3 font-medium">
                                    Status
                                </th>
                                <th className="px-4 py-3 font-medium">
                                    Announce on
                                </th>
                                <th className="px-4 py-3 font-medium">
                                    Updated
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            {posts.data.map((post) => (
                                <tr
                                    key={post.id}
                                    className="border-b last:border-0"
                                >
                                    <td className="px-4 py-3 font-medium">
                                        <Link
                                            href={show(post.id)}
                                            className="underline-offset-4 hover:underline"
                                        >
                                            {post.title}
                                        </Link>
                                    </td>
                                    <td className="px-4 py-3">{post.author}</td>
                                    <td className="px-4 py-3">
                                        <PublishingStatusBadge
                                            status={post.status}
                                            label={post.status_label}
                                        />
                                    </td>
                                    <td className="px-4 py-3 whitespace-nowrap text-muted-foreground">
                                        {post.visible_after ?? 'When approved'}
                                    </td>
                                    <td className="px-4 py-3 whitespace-nowrap text-muted-foreground">
                                        {post.updated_at}
                                    </td>
                                </tr>
                            ))}
                            {posts.data.length === 0 && (
                                <tr>
                                    <td
                                        colSpan={5}
                                        className="px-4 py-6 text-center text-muted-foreground"
                                    >
                                        No posts yet.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>

                {posts.last_page > 1 && (
                    <div className="flex justify-end gap-2">
                        {posts.prev_page_url && (
                            <Button variant="secondary" size="sm" asChild>
                                <Link href={posts.prev_page_url}>Previous</Link>
                            </Button>
                        )}
                        {posts.next_page_url && (
                            <Button variant="secondary" size="sm" asChild>
                                <Link href={posts.next_page_url}>Next</Link>
                            </Button>
                        )}
                    </div>
                )}
            </div>
        </>
    );
}

NewsIndex.layout = {
    breadcrumbs: [{ title: 'News', href: index() }],
};
