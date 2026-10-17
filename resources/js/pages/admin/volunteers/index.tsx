import { Head, Link } from '@inertiajs/react';
import Heading from '@/components/heading';
import { index as applicationsIndex } from '@/routes/admin/applications';
import { index, show } from '@/routes/admin/volunteers';

type VolunteerRoleRow = {
    id: number;
    title: string;
    members_count: number;
    pending_count: number;
};

export default function VolunteersIndex({
    volunteerRoles,
}: {
    volunteerRoles: VolunteerRoleRow[];
}) {
    return (
        <>
            <Head title="Volunteers" />
            <div className="space-y-6 p-4">
                <Heading
                    title="Volunteers"
                    description="Who is in each volunteer role"
                />
                <div className="overflow-x-auto rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                    <table className="w-full text-left text-sm">
                        <thead className="border-b bg-muted/50 text-muted-foreground">
                            <tr>
                                <th className="px-4 py-3 font-medium">Role</th>
                                <th className="px-4 py-3 font-medium">
                                    Volunteers
                                </th>
                                <th className="px-4 py-3 font-medium">
                                    Waiting for a decision
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            {volunteerRoles.map((role) => (
                                <tr
                                    key={role.id}
                                    className="border-b last:border-0"
                                >
                                    <td className="px-4 py-3 font-medium">
                                        <Link
                                            href={show(role.id)}
                                            className="underline-offset-4 hover:underline"
                                        >
                                            {role.title}
                                        </Link>
                                    </td>
                                    <td className="px-4 py-3">
                                        {role.members_count}
                                    </td>
                                    <td className="px-4 py-3">
                                        {role.pending_count > 0 ? (
                                            <Link
                                                href={applicationsIndex()}
                                                className="underline underline-offset-4"
                                            >
                                                {role.pending_count} pending
                                            </Link>
                                        ) : (
                                            <span className="text-muted-foreground">
                                                None
                                            </span>
                                        )}
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </div>
        </>
    );
}

VolunteersIndex.layout = {
    breadcrumbs: [{ title: 'Volunteers', href: index() }],
};
