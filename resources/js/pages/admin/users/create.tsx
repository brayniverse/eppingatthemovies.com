import { Form, Head } from '@inertiajs/react';
import UserController from '@/actions/App/Http/Controllers/Admin/UserController';
import UserFormFields from '@/components/admin/user-form-fields';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Label } from '@/components/ui/label';
import { create, index } from '@/routes/admin/users';
import type { RoleOption } from '@/types';

export default function CreateUser({ roles }: { roles: RoleOption[] }) {
    return (
        <>
            <Head title="Add user" />
            <div className="max-w-xl p-4">
                <Heading
                    title="Add user"
                    description="Without an invite, they can still claim the account by resetting their password with this email address."
                />
                <Form {...UserController.store.form()} className="space-y-6">
                    {({ processing, errors }) => (
                        <>
                            <UserFormFields
                                defaults={{
                                    name: '',
                                    email: '',
                                    phone: null,
                                    roles: [],
                                }}
                                roles={roles}
                                errors={errors}
                            />
                            <div className="flex items-start gap-3">
                                <Checkbox
                                    id="send_invite"
                                    name="send_invite"
                                    value="1"
                                />
                                <div className="grid gap-1">
                                    <Label htmlFor="send_invite">
                                        Send invite
                                    </Label>
                                    <p className="text-sm text-muted-foreground">
                                        Email them a link to choose a password.
                                        Leave unticked for people who will never
                                        sign in.
                                    </p>
                                </div>
                            </div>
                            <Button disabled={processing}>Add user</Button>
                        </>
                    )}
                </Form>
            </div>
        </>
    );
}

CreateUser.layout = {
    breadcrumbs: [
        { title: 'Users', href: index() },
        { title: 'Add user', href: create() },
    ],
};
