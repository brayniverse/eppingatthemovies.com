import { Head, Link } from '@inertiajs/react';
import PublishingStatusBadge from '@/components/admin/publishing-status-badge';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { cn } from '@/lib/utils';
import { create, index, show } from '@/routes/admin/programme';
import type { Paginated, PublishingStatus } from '@/types';

type ScreeningRow = {
    id: number;
    title: string | null;
    status: PublishingStatus;
    status_label: string;
    starts_at: string | null;
    visible_after: string | null;
    venue: string | null;
    tickets: { sold: number; capacity: number | null } | null;
};

type When = 'upcoming' | 'past' | 'all';

const whenOptions: { value: When; label: string }[] = [
    { value: 'upcoming', label: 'Upcoming' },
    { value: 'past', label: 'Past' },
    { value: 'all', label: 'All' },
];

function FilterLink({
    active,
    href,
    children,
}: {
    active: boolean;
    href: string;
    children: string;
}) {
    return (
        <Link
            href={href}
            preserveScroll
            className={cn(
                'rounded-md px-3 py-1.5 text-sm font-medium',
                active
                    ? 'bg-muted text-foreground'
                    : 'text-muted-foreground hover:text-foreground',
            )}
        >
            {children}
        </Link>
    );
}

export default function ProgrammeIndex({
    screenings,
    filters,
    statuses,
    canCreate,
}: {
    screenings: Paginated<ScreeningRow>;
    filters: { status: PublishingStatus | null; when: When };
    statuses: { value: PublishingStatus; label: string }[];
    canCreate: boolean;
}) {
    const url = (query: { status?: string | null; when?: When }) =>
        index.url({
            query: {
                status:
                    (query.status === undefined
                        ? filters.status
                        : query.status) ?? undefined,
                when: query.when ?? filters.when,
            },
        });

    return (
        <>
            <Head title="Programme" />
            <div className="space-y-6 p-4">
                <div className="flex flex-wrap items-start justify-between gap-4">
                    <Heading
                        title="Programme"
                        description="Plan screenings and decide when they are announced"
                    />
                    {canCreate && (
                        <Button asChild>
                            <Link href={create()}>New screening</Link>
                        </Button>
                    )}
                </div>

                <div className="flex flex-wrap gap-x-6 gap-y-2">
                    <nav className="flex gap-1" aria-label="When">
                        {whenOptions.map((option) => (
                            <FilterLink
                                key={option.value}
                                active={filters.when === option.value}
                                href={url({ when: option.value })}
                            >
                                {option.label}
                            </FilterLink>
                        ))}
                    </nav>
                    <nav className="flex flex-wrap gap-1" aria-label="Status">
                        <FilterLink
                            active={filters.status === null}
                            href={url({ status: null })}
                        >
                            Any status
                        </FilterLink>
                        {statuses.map((status) => (
                            <FilterLink
                                key={status.value}
                                active={filters.status === status.value}
                                href={url({ status: status.value })}
                            >
                                {status.label}
                            </FilterLink>
                        ))}
                    </nav>
                </div>

                <div className="overflow-x-auto rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                    <table className="w-full text-left text-sm">
                        <thead className="border-b bg-muted/50 text-muted-foreground">
                            <tr>
                                <th className="px-4 py-3 font-medium">Date</th>
                                <th className="px-4 py-3 font-medium">Film</th>
                                <th className="px-4 py-3 font-medium">Venue</th>
                                <th className="px-4 py-3 font-medium">
                                    Status
                                </th>
                                <th className="px-4 py-3 font-medium">
                                    Announce on
                                </th>
                                <th className="px-4 py-3 font-medium">
                                    Tickets sold
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            {screenings.data.map((screening) => (
                                <tr
                                    key={screening.id}
                                    className="border-b last:border-0"
                                >
                                    <td className="px-4 py-3 whitespace-nowrap">
                                        {screening.starts_at ?? 'No date yet'}
                                    </td>
                                    <td className="px-4 py-3 font-medium">
                                        <Link
                                            href={show(screening.id)}
                                            className="underline-offset-4 hover:underline"
                                        >
                                            {screening.title ?? 'Untitled'}
                                        </Link>
                                    </td>
                                    <td className="px-4 py-3">
                                        {screening.venue ?? '—'}
                                    </td>
                                    <td className="px-4 py-3">
                                        <PublishingStatusBadge
                                            status={screening.status}
                                            label={screening.status_label}
                                        />
                                    </td>
                                    <td className="px-4 py-3 whitespace-nowrap text-muted-foreground">
                                        {screening.visible_after ??
                                            'When approved'}
                                    </td>
                                    <td className="px-4 py-3 whitespace-nowrap text-muted-foreground">
                                        {screening.tickets
                                            ? `${screening.tickets.sold} / ${screening.tickets.capacity ?? '?'}`
                                            : '—'}
                                    </td>
                                </tr>
                            ))}
                            {screenings.data.length === 0 && (
                                <tr>
                                    <td
                                        colSpan={6}
                                        className="px-4 py-6 text-center text-muted-foreground"
                                    >
                                        No screenings match these filters.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>

                {screenings.last_page > 1 && (
                    <div className="flex items-center justify-between text-sm">
                        <span className="text-muted-foreground">
                            Page {screenings.current_page} of{' '}
                            {screenings.last_page}
                        </span>
                        <div className="flex gap-2">
                            {screenings.prev_page_url && (
                                <Button variant="secondary" size="sm" asChild>
                                    <Link href={screenings.prev_page_url}>
                                        Previous
                                    </Link>
                                </Button>
                            )}
                            {screenings.next_page_url && (
                                <Button variant="secondary" size="sm" asChild>
                                    <Link href={screenings.next_page_url}>
                                        Next
                                    </Link>
                                </Button>
                            )}
                        </div>
                    </div>
                )}
            </div>
        </>
    );
}

ProgrammeIndex.layout = {
    breadcrumbs: [{ title: 'Programme', href: index() }],
};
