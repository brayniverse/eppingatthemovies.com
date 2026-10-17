import { Head, Link } from '@inertiajs/react';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { cn } from '@/lib/utils';
import { index, show } from '@/routes/admin/sponsor-enquiries';
import type { Paginated } from '@/types';

type EnquiryRow = {
    id: number;
    name: string;
    email: string;
    organisation: string | null;
    created_at: string;
};

export default function SponsorEnquiriesIndex({
    enquiries,
    status,
    statuses,
}: {
    enquiries: Paginated<EnquiryRow>;
    status: string;
    statuses: { value: string; label: string }[];
}) {
    return (
        <>
            <Head title="Sponsor enquiries" />
            <div className="space-y-6 p-4">
                <Heading
                    title="Sponsor enquiries"
                    description="People and businesses who have asked about supporting us"
                />

                <nav className="flex gap-1" aria-label="Status">
                    {statuses.map((option) => (
                        <Link
                            key={option.value}
                            href={index({ query: { status: option.value } })}
                            className={cn(
                                'rounded-md px-3 py-1.5 text-sm font-medium',
                                status === option.value
                                    ? 'bg-muted text-foreground'
                                    : 'text-muted-foreground hover:text-foreground',
                            )}
                        >
                            {option.label}
                        </Link>
                    ))}
                </nav>

                <div className="overflow-x-auto rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                    <table className="w-full text-left text-sm">
                        <thead className="border-b bg-muted/50 text-muted-foreground">
                            <tr>
                                <th className="px-4 py-3 font-medium">From</th>
                                <th className="px-4 py-3 font-medium">
                                    Organisation
                                </th>
                                <th className="px-4 py-3 font-medium">
                                    Received
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            {enquiries.data.map((enquiry) => (
                                <tr
                                    key={enquiry.id}
                                    className="border-b last:border-0"
                                >
                                    <td className="px-4 py-3">
                                        <Link
                                            href={show(enquiry.id)}
                                            className="font-medium underline-offset-4 hover:underline"
                                        >
                                            {enquiry.name}
                                        </Link>
                                        <div className="text-muted-foreground">
                                            {enquiry.email}
                                        </div>
                                    </td>
                                    <td className="px-4 py-3">
                                        {enquiry.organisation ?? '—'}
                                    </td>
                                    <td className="px-4 py-3 whitespace-nowrap text-muted-foreground">
                                        {enquiry.created_at}
                                    </td>
                                </tr>
                            ))}
                            {enquiries.data.length === 0 && (
                                <tr>
                                    <td
                                        colSpan={3}
                                        className="px-4 py-6 text-center text-muted-foreground"
                                    >
                                        No enquiries here.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>

                {enquiries.last_page > 1 && (
                    <div className="flex justify-end gap-2">
                        {enquiries.prev_page_url && (
                            <Button variant="secondary" size="sm" asChild>
                                <Link href={enquiries.prev_page_url}>
                                    Previous
                                </Link>
                            </Button>
                        )}
                        {enquiries.next_page_url && (
                            <Button variant="secondary" size="sm" asChild>
                                <Link href={enquiries.next_page_url}>Next</Link>
                            </Button>
                        )}
                    </div>
                )}
            </div>
        </>
    );
}

SponsorEnquiriesIndex.layout = {
    breadcrumbs: [{ title: 'Sponsor enquiries', href: index() }],
};
