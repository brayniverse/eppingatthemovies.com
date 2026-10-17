import { Form, Head, Link } from '@inertiajs/react';
import Heading from '@/components/heading';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { create, edit, index } from '@/routes/admin/users';
import type { Paginated } from '@/types';

type UserRow = {
    id: number;
    name: string;
    email: string;
    phone: string | null;
    roles: string[];
    has_password: boolean;
    invited_at: string | null;
    email_verified: boolean;
    can_update: boolean;
};

export default function UsersIndex({
    users,
    filters,
    canCreate,
}: {
    users: Paginated<UserRow>;
    filters: { search: string };
    canCreate: boolean;
}) {
    return (
        <>
            <Head title="Users" />
            <div className="space-y-6 p-4">
                <div className="flex flex-wrap items-start justify-between gap-4">
                    <Heading
                        title="Users"
                        description="Volunteers, members and staff"
                    />
                    {canCreate && (
                        <Button asChild>
                            <Link href={create()}>Add user</Link>
                        </Button>
                    )}
                </div>

                <Form {...index.form()} className="flex max-w-md gap-2">
                    <Input
                        name="search"
                        type="search"
                        defaultValue={filters.search}
                        placeholder="Search by name or email"
                        aria-label="Search users"
                    />
                    <Button type="submit" variant="secondary">
                        Search
                    </Button>
                </Form>

                <div className="overflow-x-auto rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                    <table className="w-full text-left text-sm">
                        <thead className="border-b bg-muted/50 text-muted-foreground">
                            <tr>
                                <th className="px-4 py-3 font-medium">Name</th>
                                <th className="px-4 py-3 font-medium">
                                    Contact
                                </th>
                                <th className="px-4 py-3 font-medium">Roles</th>
                                <th className="px-4 py-3 font-medium">
                                    Account
                                </th>
                                <th className="px-4 py-3" />
                            </tr>
                        </thead>
                        <tbody>
                            {users.data.map((user) => (
                                <tr
                                    key={user.id}
                                    className="border-b last:border-0"
                                >
                                    <td className="px-4 py-3 font-medium">
                                        {user.name}
                                    </td>
                                    <td className="px-4 py-3">
                                        <div>{user.email}</div>
                                        {user.phone && (
                                            <div className="text-muted-foreground">
                                                {user.phone}
                                            </div>
                                        )}
                                    </td>
                                    <td className="px-4 py-3">
                                        <div className="flex flex-wrap gap-1">
                                            {user.roles.map((role) => (
                                                <Badge
                                                    key={role}
                                                    variant="secondary"
                                                >
                                                    {role}
                                                </Badge>
                                            ))}
                                        </div>
                                    </td>
                                    <td className="px-4 py-3 text-muted-foreground">
                                        {!user.has_password
                                            ? user.invited_at
                                                ? `Invited ${user.invited_at}`
                                                : 'Not claimed'
                                            : user.email_verified
                                              ? 'Active'
                                              : 'Unverified'}
                                    </td>
                                    <td className="px-4 py-3 text-right">
                                        {user.can_update && (
                                            <Link
                                                href={edit(user.id)}
                                                className="underline underline-offset-4"
                                            >
                                                Edit
                                            </Link>
                                        )}
                                    </td>
                                </tr>
                            ))}
                            {users.data.length === 0 && (
                                <tr>
                                    <td
                                        colSpan={5}
                                        className="px-4 py-6 text-center text-muted-foreground"
                                    >
                                        No users found.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>

                {users.last_page > 1 && (
                    <div className="flex items-center justify-between text-sm">
                        <span className="text-muted-foreground">
                            Page {users.current_page} of {users.last_page}
                        </span>
                        <div className="flex gap-2">
                            {users.prev_page_url && (
                                <Button variant="secondary" size="sm" asChild>
                                    <Link
                                        href={users.prev_page_url}
                                        preserveScroll
                                    >
                                        Previous
                                    </Link>
                                </Button>
                            )}
                            {users.next_page_url && (
                                <Button variant="secondary" size="sm" asChild>
                                    <Link
                                        href={users.next_page_url}
                                        preserveScroll
                                    >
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

UsersIndex.layout = {
    breadcrumbs: [{ title: 'Users', href: index() }],
};
