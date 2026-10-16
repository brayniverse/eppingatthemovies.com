import { Head, Link } from '@inertiajs/react';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { create, edit, index } from '@/routes/admin/roles';

type RoleRow = {
    id: number;
    name: string;
    users_count: number;
    permissions_count: number;
    can_update: boolean;
};

export default function RolesIndex({ roles }: { roles: RoleRow[] }) {
    return (
        <>
            <Head title="Roles" />
            <div className="space-y-6 p-4">
                <div className="flex flex-wrap items-start justify-between gap-4">
                    <Heading
                        title="Roles"
                        description="Group permissions into roles and assign them to users"
                    />
                    <Button asChild>
                        <Link href={create()}>Add role</Link>
                    </Button>
                </div>

                <div className="overflow-x-auto rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                    <table className="w-full text-left text-sm">
                        <thead className="border-b bg-muted/50 text-muted-foreground">
                            <tr>
                                <th className="px-4 py-3 font-medium">Name</th>
                                <th className="px-4 py-3 font-medium">Users</th>
                                <th className="px-4 py-3 font-medium">
                                    Permissions
                                </th>
                                <th className="px-4 py-3" />
                            </tr>
                        </thead>
                        <tbody>
                            {roles.map((role) => (
                                <tr
                                    key={role.id}
                                    className="border-b last:border-0"
                                >
                                    <td className="px-4 py-3 font-medium">
                                        {role.name}
                                    </td>
                                    <td className="px-4 py-3">
                                        {role.users_count}
                                    </td>
                                    <td className="px-4 py-3">
                                        {role.permissions_count}
                                    </td>
                                    <td className="px-4 py-3 text-right">
                                        {role.can_update ? (
                                            <Link
                                                href={edit(role.id)}
                                                className="underline underline-offset-4"
                                            >
                                                Edit
                                            </Link>
                                        ) : (
                                            <span className="text-muted-foreground">
                                                Managed automatically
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

RolesIndex.layout = {
    breadcrumbs: [{ title: 'Roles', href: index() }],
};
