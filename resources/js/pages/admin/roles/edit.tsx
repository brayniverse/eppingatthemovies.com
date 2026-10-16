import { Form, Head } from '@inertiajs/react';
import RoleController from '@/actions/App/Http/Controllers/Admin/RoleController';
import ConfirmDelete from '@/components/admin/confirm-delete';
import RoleFormFields from '@/components/admin/role-form-fields';
import type { RoleFormDefaults } from '@/components/admin/role-form-fields';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { index } from '@/routes/admin/roles';
import type { PermissionOption } from '@/types';

export default function EditRole({
    role,
    permissions,
}: {
    role: RoleFormDefaults & { id: number; users_count: number };
    permissions: PermissionOption[];
}) {
    return (
        <>
            <Head title={`Edit ${role.name}`} />
            <div className="max-w-xl space-y-10 p-4">
                <div>
                    <Heading title={`Edit ${role.name}`} />
                    <Form
                        {...RoleController.update.form(role.id)}
                        options={{ preserveScroll: true }}
                        className="space-y-6"
                    >
                        {({ processing, errors }) => (
                            <>
                                <RoleFormFields
                                    defaults={role}
                                    permissions={permissions}
                                    errors={errors}
                                />
                                <Button disabled={processing}>Save</Button>
                            </>
                        )}
                    </Form>
                </div>

                <div className="space-y-4">
                    <Heading
                        variant="small"
                        title="Delete role"
                        description={`${role.users_count} ${role.users_count === 1 ? 'user has' : 'users have'} this role and will lose its permissions.`}
                    />
                    <ConfirmDelete
                        form={RoleController.destroy.form(role.id)}
                        label="Delete role"
                        title={`Delete the ${role.name} role?`}
                        description="Everyone with this role will lose its permissions."
                    />
                </div>
            </div>
        </>
    );
}

EditRole.layout = {
    breadcrumbs: [{ title: 'Roles', href: index() }],
};
