import { Form, Head } from '@inertiajs/react';
import UserController from '@/actions/App/Http/Controllers/Admin/UserController';
import UserInvitationController from '@/actions/App/Http/Controllers/Admin/UserInvitationController';
import ConfirmDelete from '@/components/admin/confirm-delete';
import UserFormFields from '@/components/admin/user-form-fields';
import type { UserFormDefaults } from '@/components/admin/user-form-fields';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { index } from '@/routes/admin/users';
import type { RoleOption } from '@/types';

export default function EditUser({
    user,
    roles,
    canDelete,
    canInvite,
}: {
    user: UserFormDefaults & { id: number; invited_at: string | null };
    roles: RoleOption[];
    canDelete: boolean;
    canInvite: boolean;
}) {
    return (
        <>
            <Head title={`Edit ${user.name}`} />
            <div className="max-w-xl space-y-10 p-4">
                <div>
                    <Heading title={`Edit ${user.name}`} />
                    <Form
                        {...UserController.update.form(user.id)}
                        options={{ preserveScroll: true }}
                        className="space-y-6"
                    >
                        {({ processing, errors }) => (
                            <>
                                <UserFormFields
                                    defaults={user}
                                    roles={roles}
                                    errors={errors}
                                />
                                <Button disabled={processing}>Save</Button>
                            </>
                        )}
                    </Form>
                </div>

                {canInvite && (
                    <div className="space-y-4">
                        <Heading
                            variant="small"
                            title="Invite"
                            description={
                                user.invited_at
                                    ? `Invited ${user.invited_at}. Sending again emails a fresh link; the link lasts 7 days.`
                                    : 'Email a link for choosing a password. The link lasts 7 days.'
                            }
                        />
                        <Form
                            {...UserInvitationController.store.form(user.id)}
                            options={{ preserveScroll: true }}
                        >
                            {({ processing }) => (
                                <Button
                                    variant="secondary"
                                    disabled={processing}
                                >
                                    {user.invited_at
                                        ? 'Resend invite'
                                        : 'Send invite'}
                                </Button>
                            )}
                        </Form>
                    </div>
                )}

                {canDelete && (
                    <div className="space-y-4">
                        <Heading
                            variant="small"
                            title="Delete user"
                            description="Permanently remove this person and their personal details."
                        />
                        <ConfirmDelete
                            form={UserController.destroy.form(user.id)}
                            label="Delete user"
                            title={`Delete ${user.name}?`}
                            description="This cannot be undone. Their name will no longer appear against anything they did."
                        />
                    </div>
                )}
            </div>
        </>
    );
}

EditUser.layout = {
    breadcrumbs: [{ title: 'Users', href: index() }],
};
