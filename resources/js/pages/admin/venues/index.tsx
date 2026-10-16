import { Head, Link } from '@inertiajs/react';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { cn } from '@/lib/utils';
import { create, edit, index } from '@/routes/admin/venues';

type VenueRow = {
    id: number;
    name: string;
    address: string | null;
    screenings_count: number;
};

export default function VenuesIndex({
    venues,
    archived,
}: {
    venues: VenueRow[];
    archived: boolean;
}) {
    const tabClass = (active: boolean) =>
        cn(
            'rounded-md px-3 py-1.5 text-sm font-medium',
            active
                ? 'bg-muted text-foreground'
                : 'text-muted-foreground hover:text-foreground',
        );

    return (
        <>
            <Head title="Venues" />
            <div className="space-y-6 p-4">
                <div className="flex flex-wrap items-start justify-between gap-4">
                    <Heading
                        title="Venues"
                        description="Places where screenings are held"
                    />
                    <Button asChild>
                        <Link href={create()}>Add venue</Link>
                    </Button>
                </div>

                <nav className="flex gap-1" aria-label="Venue status">
                    <Link href={index()} className={tabClass(!archived)}>
                        Active
                    </Link>
                    <Link
                        href={index({ query: { archived: 1 } })}
                        className={tabClass(archived)}
                    >
                        Archived
                    </Link>
                </nav>

                <div className="overflow-x-auto rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                    <table className="w-full text-left text-sm">
                        <thead className="border-b bg-muted/50 text-muted-foreground">
                            <tr>
                                <th className="px-4 py-3 font-medium">Name</th>
                                <th className="px-4 py-3 font-medium">
                                    Address
                                </th>
                                <th className="px-4 py-3 font-medium">
                                    Screenings
                                </th>
                                <th className="px-4 py-3" />
                            </tr>
                        </thead>
                        <tbody>
                            {venues.map((venue) => (
                                <tr
                                    key={venue.id}
                                    className="border-b last:border-0"
                                >
                                    <td className="px-4 py-3 font-medium">
                                        {venue.name}
                                    </td>
                                    <td className="px-4 py-3 whitespace-pre-line text-muted-foreground">
                                        {venue.address ?? 'No address yet'}
                                    </td>
                                    <td className="px-4 py-3">
                                        {venue.screenings_count}
                                    </td>
                                    <td className="px-4 py-3 text-right">
                                        <Link
                                            href={edit(venue.id)}
                                            className="underline underline-offset-4"
                                        >
                                            Edit
                                        </Link>
                                    </td>
                                </tr>
                            ))}
                            {venues.length === 0 && (
                                <tr>
                                    <td
                                        colSpan={4}
                                        className="px-4 py-6 text-center text-muted-foreground"
                                    >
                                        {archived
                                            ? 'No archived venues.'
                                            : 'No venues yet.'}
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </>
    );
}

VenuesIndex.layout = {
    breadcrumbs: [{ title: 'Venues', href: index() }],
};
