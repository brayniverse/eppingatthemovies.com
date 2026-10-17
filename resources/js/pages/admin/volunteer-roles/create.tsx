import { Form, Head } from '@inertiajs/react';
import VolunteerRoleController from '@/actions/App/Http/Controllers/Admin/VolunteerRoleController';
import VolunteerRoleFormFields from '@/components/admin/volunteer-role-form-fields';
import type { VolunteerRoleFormOptions } from '@/components/admin/volunteer-role-form-fields';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { create, index } from '@/routes/admin/volunteer-roles';

export default function CreateVolunteerRole(options: VolunteerRoleFormOptions) {
    return (
        <>
            <Head title="Add volunteer role" />
            <div className="max-w-2xl p-4">
                <Heading title="Add volunteer role" />
                <Form
                    {...VolunteerRoleController.store.form()}
                    className="space-y-6"
                >
                    {({ processing, errors }) => (
                        <>
                            <VolunteerRoleFormFields
                                defaults={{
                                    title: '',
                                    icon: options.icons[0]?.value ?? '',
                                    need: null,
                                    is_urgent: false,
                                    skills: '',
                                    commitment: null,
                                    blurb: null,
                                    role_id: null,
                                    is_visible: true,
                                    is_accepting_applications: true,
                                }}
                                options={options}
                                errors={errors}
                            />
                            <Button disabled={processing}>
                                Add volunteer role
                            </Button>
                        </>
                    )}
                </Form>
            </div>
        </>
    );
}

CreateVolunteerRole.layout = {
    breadcrumbs: [
        { title: 'Volunteer roles', href: index() },
        { title: 'Add volunteer role', href: create() },
    ],
};
