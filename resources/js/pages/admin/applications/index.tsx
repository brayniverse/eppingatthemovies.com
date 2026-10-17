import { Head, Link } from '@inertiajs/react';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { cn } from '@/lib/utils';
import { index, show } from '@/routes/admin/applications';
import type { Paginated } from '@/types';

type ApplicationRow = {
    id: number;
    name: string;
    email: string;
    role: string;
    created_at: string;
};

export default function ApplicationsIndex({
    applications,
    status,
    statuses,
}: {
    applications: Paginated<ApplicationRow>;
    status: string;
    statuses: { value: string; label: string }[];
}) {
    return (
        <>
            <Head title="Applications" />
            <div className="space-y-6 p-4">
                <Heading
                    title="Volunteer applications"
                    description="People who have offered to help"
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
                                <th className="px-4 py-3 font-medium">
                                    Applicant
                                </th>
                                <th className="px-4 py-3 font-medium">Role</th>
                                <th className="px-4 py-3 font-medium">
                                    Applied
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            {applications.data.map((application) => (
                                <tr
                                    key={application.id}
                                    className="border-b last:border-0"
                                >
                                    <td className="px-4 py-3">
                                        <Link
                                            href={show(application.id)}
                                            className="font-medium underline-offset-4 hover:underline"
                                        >
                                            {application.name}
                                        </Link>
                                        <div className="text-muted-foreground">
                                            {application.email}
                                        </div>
                                    </td>
                                    <td className="px-4 py-3">
                                        {application.role}
                                    </td>
                                    <td className="px-4 py-3 whitespace-nowrap text-muted-foreground">
                                        {application.created_at}
                                    </td>
                                </tr>
                            ))}
                            {applications.data.length === 0 && (
                                <tr>
                                    <td
                                        colSpan={3}
                                        className="px-4 py-6 text-center text-muted-foreground"
                                    >
                                        No applications here.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>

                {applications.last_page > 1 && (
                    <div className="flex justify-end gap-2">
                        {applications.prev_page_url && (
                            <Button variant="secondary" size="sm" asChild>
                                <Link href={applications.prev_page_url}>
                                    Previous
                                </Link>
                            </Button>
                        )}
                        {applications.next_page_url && (
                            <Button variant="secondary" size="sm" asChild>
                                <Link href={applications.next_page_url}>
                                    Next
                                </Link>
                            </Button>
                        )}
                    </div>
                )}
            </div>
        </>
    );
}

ApplicationsIndex.layout = {
    breadcrumbs: [{ title: 'Applications', href: index() }],
};
