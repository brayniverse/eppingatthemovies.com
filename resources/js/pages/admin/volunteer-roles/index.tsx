import { Head, Link } from '@inertiajs/react';
import MoveButtons from '@/components/admin/move-buttons';
import Heading from '@/components/heading';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { create, edit, index, move } from '@/routes/admin/volunteer-roles';

type VolunteerRoleRow = {
    id: number;
    title: string;
    need: string | null;
    is_urgent: boolean;
    is_visible: boolean;
    is_accepting_applications: boolean;
    permission_role: string | null;
};

export default function VolunteerRolesIndex({
    volunteerRoles,
}: {
    volunteerRoles: VolunteerRoleRow[];
}) {
    return (
        <>
            <Head title="Volunteer roles" />
            <div className="space-y-6 p-4">
                <div className="flex flex-wrap items-start justify-between gap-4">
                    <Heading
                        title="Volunteer roles"
                        description="Shown on the homepage in this order"
                    />
                    <Button asChild>
                        <Link href={create()}>Add volunteer role</Link>
                    </Button>
                </div>

                <div className="overflow-x-auto rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                    <table className="w-full text-left text-sm">
                        <tbody>
                            {volunteerRoles.map((role, position) => (
                                <tr
                                    key={role.id}
                                    className="border-b last:border-0"
                                >
                                    <td className="w-20 px-4 py-3">
                                        <MoveButtons
                                            route={move(role.id)}
                                            isFirst={position === 0}
                                            isLast={
                                                position ===
                                                volunteerRoles.length - 1
                                            }
                                            label={role.title}
                                        />
                                    </td>
                                    <td className="px-4 py-3">
                                        <div className="font-medium">
                                            {role.title}
                                        </div>
                                        {role.need && (
                                            <div className="text-muted-foreground">
                                                {role.need}
                                            </div>
                                        )}
                                    </td>
                                    <td className="px-4 py-3">
                                        <div className="flex flex-wrap gap-1">
                                            {role.is_urgent && (
                                                <Badge>Urgent</Badge>
                                            )}
                                            {!role.is_visible && (
                                                <Badge variant="secondary">
                                                    Hidden
                                                </Badge>
                                            )}
                                            {!role.is_accepting_applications && (
                                                <Badge variant="secondary">
                                                    Not taking applications
                                                </Badge>
                                            )}
                                            {role.permission_role && (
                                                <Badge variant="outline">
                                                    Grants{' '}
                                                    {role.permission_role}
                                                </Badge>
                                            )}
                                        </div>
                                    </td>
                                    <td className="px-4 py-3 text-right">
                                        <Link
                                            href={edit(role.id)}
                                            className="underline underline-offset-4"
                                        >
                                            Edit
                                        </Link>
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

VolunteerRolesIndex.layout = {
    breadcrumbs: [{ title: 'Volunteer roles', href: index() }],
};
