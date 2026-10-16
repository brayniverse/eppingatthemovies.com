import { Form, Head } from '@inertiajs/react';
import RoleController from '@/actions/App/Http/Controllers/Admin/RoleController';
import RoleFormFields from '@/components/admin/role-form-fields';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { create, index } from '@/routes/admin/roles';
import type { PermissionOption } from '@/types';

export default function CreateRole({
    permissions,
}: {
    permissions: PermissionOption[];
}) {
    return (
        <>
            <Head title="Add role" />
            <div className="max-w-xl p-4">
                <Heading title="Add role" />
                <Form {...RoleController.store.form()} className="space-y-6">
                    {({ processing, errors }) => (
                        <>
                            <RoleFormFields
                                defaults={{ name: '', permissions: [] }}
                                permissions={permissions}
                                errors={errors}
                            />
                            <Button disabled={processing}>Add role</Button>
                        </>
                    )}
                </Form>
            </div>
        </>
    );
}

CreateRole.layout = {
    breadcrumbs: [
        { title: 'Roles', href: index() },
        { title: 'Add role', href: create() },
    ],
};
