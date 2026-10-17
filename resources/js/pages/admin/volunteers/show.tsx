import { Form, Head } from '@inertiajs/react';
import VolunteerController from '@/actions/App/Http/Controllers/Admin/VolunteerController';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { index } from '@/routes/admin/volunteers';

type Member = {
    id: number;
    name: string;
    email: string;
    phone: string | null;
    joined_at: string;
};

export default function VolunteerRoleMembers({
    volunteerRole,
    members,
}: {
    volunteerRole: { id: number; title: string; grants_role: string | null };
    members: Member[];
}) {
    return (
        <>
            <Head title={volunteerRole.title} />
            <div className="max-w-3xl space-y-8 p-4">
                <Heading
                    title={volunteerRole.title}
                    description={
                        volunteerRole.grants_role
                            ? `Volunteers in this role also get the ${volunteerRole.grants_role} role.`
                            : undefined
                    }
                />

                <Form
                    {...VolunteerController.storeMember.form(volunteerRole.id)}
                    options={{ preserveScroll: true }}
                    resetOnSuccess
                    className="space-y-2"
                >
                    {({ processing, errors }) => (
                        <>
                            <label
                                htmlFor="email"
                                className="text-sm font-medium"
                            >
                                Add someone who already has an account
                            </label>
                            <div className="flex max-w-md gap-2">
                                <Input
                                    id="email"
                                    name="email"
                                    type="email"
                                    placeholder="Email address"
                                    required
                                />
                                <Button disabled={processing}>Add</Button>
                            </div>
                            <InputError message={errors.email} />
                        </>
                    )}
                </Form>

                <div className="overflow-x-auto rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                    <table className="w-full text-left text-sm">
                        <thead className="border-b bg-muted/50 text-muted-foreground">
                            <tr>
                                <th className="px-4 py-3 font-medium">Name</th>
                                <th className="px-4 py-3 font-medium">
                                    Contact
                                </th>
                                <th className="px-4 py-3 font-medium">
                                    Joined
                                </th>
                                <th className="px-4 py-3" />
                            </tr>
                        </thead>
                        <tbody>
                            {members.map((member) => (
                                <tr
                                    key={member.id}
                                    className="border-b last:border-0"
                                >
                                    <td className="px-4 py-3 font-medium">
                                        {member.name}
                                    </td>
                                    <td className="px-4 py-3">
                                        <div>{member.email}</div>
                                        {member.phone && (
                                            <div className="text-muted-foreground">
                                                {member.phone}
                                            </div>
                                        )}
                                    </td>
                                    <td className="px-4 py-3 text-muted-foreground">
                                        {member.joined_at}
                                    </td>
                                    <td className="px-4 py-3 text-right">
                                        <Form
                                            {...VolunteerController.destroyMember.form(
                                                {
                                                    volunteerRole:
                                                        volunteerRole.id,
                                                    user: member.id,
                                                },
                                            )}
                                            options={{ preserveScroll: true }}
                                            onBefore={() =>
                                                confirm(
                                                    `Remove ${member.name} from ${volunteerRole.title}?`,
                                                )
                                            }
                                        >
                                            {({ processing, errors }) => (
                                                <>
                                                    <Button
                                                        variant="ghost"
                                                        size="sm"
                                                        disabled={processing}
                                                    >
                                                        Remove
                                                    </Button>
                                                    <InputError
                                                        message={errors.member}
                                                    />
                                                </>
                                            )}
                                        </Form>
                                    </td>
                                </tr>
                            ))}
                            {members.length === 0 && (
                                <tr>
                                    <td
                                        colSpan={4}
                                        className="px-4 py-6 text-center text-muted-foreground"
                                    >
                                        Nobody is in this role yet.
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

VolunteerRoleMembers.layout = {
    breadcrumbs: [{ title: 'Volunteers', href: index() }],
};
