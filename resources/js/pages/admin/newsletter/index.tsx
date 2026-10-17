import { Form, Head, Link } from '@inertiajs/react';
import NewsletterEditionController from '@/actions/App/Http/Controllers/Admin/NewsletterEditionController';
import NewsletterSyncController from '@/actions/App/Http/Controllers/Admin/NewsletterSyncController';
import Heading from '@/components/heading';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { index } from '@/routes/admin/newsletter';
import { show } from '@/routes/newsletter';
import type { Paginated } from '@/types';

type EditionRow = {
    id: number;
    subject: string;
    slug: string;
    is_hidden: boolean;
    sent_at: string;
};

export default function NewsletterEditionsIndex({
    editions,
    canSync,
}: {
    editions: Paginated<EditionRow>;
    canSync: boolean;
}) {
    return (
        <>
            <Head title="Newsletter" />
            <div className="space-y-6 p-4">
                <div className="flex flex-wrap items-start justify-between gap-4">
                    <Heading
                        title="Newsletter"
                        description="Editions sent from the Mailchimp newsletter folder are added to the public archive every morning"
                    />
                    {canSync && (
                        <Form {...NewsletterSyncController.store.form()}>
                            {({ processing }) => (
                                <Button disabled={processing}>Sync now</Button>
                            )}
                        </Form>
                    )}
                </div>

                {!canSync && (
                    <p className="rounded-xl border border-sidebar-border/70 p-4 text-sm text-muted-foreground dark:border-sidebar-border">
                        Mailchimp isn't connected yet. Set MAILCHIMP_API_KEY,
                        MAILCHIMP_AUDIENCE_ID and MAILCHIMP_FOLDER_ID to start
                        importing editions.
                    </p>
                )}

                <div className="overflow-x-auto rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                    <table className="w-full text-left text-sm">
                        <thead className="border-b bg-muted/50 text-muted-foreground">
                            <tr>
                                <th className="px-4 py-3 font-medium">
                                    Edition
                                </th>
                                <th className="px-4 py-3 font-medium">Sent</th>
                                <th className="px-4 py-3 font-medium">
                                    <span className="sr-only">Actions</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            {editions.data.map((edition) => (
                                <tr
                                    key={edition.id}
                                    className="border-b last:border-0"
                                >
                                    <td className="px-4 py-3">
                                        <div className="flex flex-wrap items-center gap-2">
                                            {edition.is_hidden ? (
                                                <span className="font-medium">
                                                    {edition.subject}
                                                </span>
                                            ) : (
                                                <a
                                                    href={
                                                        show(edition.slug).url
                                                    }
                                                    target="_blank"
                                                    rel="noreferrer"
                                                    className="font-medium underline-offset-4 hover:underline"
                                                >
                                                    {edition.subject}
                                                </a>
                                            )}
                                            {edition.is_hidden && (
                                                <Badge variant="secondary">
                                                    Hidden
                                                </Badge>
                                            )}
                                        </div>
                                    </td>
                                    <td className="px-4 py-3 whitespace-nowrap text-muted-foreground">
                                        {edition.sent_at}
                                    </td>
                                    <td className="px-4 py-3 text-right">
                                        <Form
                                            {...NewsletterEditionController.update.form(
                                                edition.id,
                                            )}
                                            transform={() => ({
                                                is_hidden: !edition.is_hidden,
                                            })}
                                            options={{ preserveScroll: true }}
                                        >
                                            {({ processing }) => (
                                                <Button
                                                    variant="ghost"
                                                    size="sm"
                                                    disabled={processing}
                                                >
                                                    {edition.is_hidden
                                                        ? 'Show'
                                                        : 'Hide'}
                                                </Button>
                                            )}
                                        </Form>
                                    </td>
                                </tr>
                            ))}
                            {editions.data.length === 0 && (
                                <tr>
                                    <td
                                        colSpan={3}
                                        className="px-4 py-6 text-center text-muted-foreground"
                                    >
                                        No editions imported yet.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>

                {editions.last_page > 1 && (
                    <div className="flex justify-end gap-2">
                        {editions.prev_page_url && (
                            <Button variant="secondary" size="sm" asChild>
                                <Link href={editions.prev_page_url}>
                                    Previous
                                </Link>
                            </Button>
                        )}
                        {editions.next_page_url && (
                            <Button variant="secondary" size="sm" asChild>
                                <Link href={editions.next_page_url}>Next</Link>
                            </Button>
                        )}
                    </div>
                )}
            </div>
        </>
    );
}

NewsletterEditionsIndex.layout = {
    breadcrumbs: [{ title: 'Newsletter', href: index() }],
};
