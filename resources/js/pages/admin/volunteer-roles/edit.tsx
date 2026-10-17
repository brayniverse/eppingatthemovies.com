import { Form, Head } from '@inertiajs/react';
import VolunteerRoleController from '@/actions/App/Http/Controllers/Admin/VolunteerRoleController';
import ConfirmDelete from '@/components/admin/confirm-delete';
import VolunteerRoleFormFields from '@/components/admin/volunteer-role-form-fields';
import type {
    VolunteerRoleFormOptions,
    VolunteerRoleFormValues,
} from '@/components/admin/volunteer-role-form-fields';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { index } from '@/routes/admin/volunteer-roles';

export default function EditVolunteerRole({
    volunteerRole,
    canDelete,
    ...options
}: VolunteerRoleFormOptions & {
    volunteerRole: VolunteerRoleFormValues & { id: number };
    canDelete: boolean;
}) {
    return (
        <>
            <Head title={`Edit ${volunteerRole.title}`} />
            <div className="max-w-2xl space-y-10 p-4">
                <div>
                    <Heading title={`Edit ${volunteerRole.title}`} />
                    <Form
                        {...VolunteerRoleController.update.form(
                            volunteerRole.id,
                        )}
                        options={{ preserveScroll: true }}
                        className="space-y-6"
                    >
                        {({ processing, errors }) => (
                            <>
                                <VolunteerRoleFormFields
                                    defaults={volunteerRole}
                                    options={options}
                                    errors={errors}
                                />
                                <Button disabled={processing}>Save</Button>
                            </>
                        )}
                    </Form>
                </div>
                {canDelete ? (
                    <div className="space-y-4">
                        <Heading
                            variant="small"
                            title="Delete volunteer role"
                            description="To take it off the website temporarily, untick “Show on the website” instead."
                        />
                        <ConfirmDelete
                            form={VolunteerRoleController.destroy.form(
                                volunteerRole.id,
                            )}
                            label="Delete volunteer role"
                            title={`Delete ${volunteerRole.title}?`}
                            description="It will be removed from the website."
                        />
                    </div>
                ) : (
                    <p className="text-sm text-muted-foreground">
                        This role has volunteers or applications, so it can’t be
                        deleted. Untick “Show on the website” to hide it.
                    </p>
                )}
            </div>
        </>
    );
}

EditVolunteerRole.layout = {
    breadcrumbs: [{ title: 'Volunteer roles', href: index() }],
};
