import CheckboxList from '@/components/admin/checkbox-list';
import InputError from '@/components/input-error';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { RoleOption } from '@/types';

export type UserFormDefaults = {
    name: string;
    email: string;
    phone: string | null;
    roles: number[];
};

export default function UserFormFields({
    defaults,
    roles,
    errors,
}: {
    defaults: UserFormDefaults;
    roles: RoleOption[];
    errors: Record<string, string | undefined>;
}) {
    return (
        <>
            <div className="grid gap-2">
                <Label htmlFor="name">Name</Label>
                <Input
                    id="name"
                    name="name"
                    defaultValue={defaults.name}
                    required
                />
                <InputError message={errors.name} />
            </div>

            <div className="grid gap-2">
                <Label htmlFor="email">Email address</Label>
                <Input
                    id="email"
                    type="email"
                    name="email"
                    defaultValue={defaults.email}
                    required
                />
                <InputError message={errors.email} />
            </div>

            <div className="grid gap-2">
                <Label htmlFor="phone">Phone</Label>
                <Input
                    id="phone"
                    type="tel"
                    name="phone"
                    defaultValue={defaults.phone ?? ''}
                />
                <InputError message={errors.phone} />
            </div>

            <fieldset className="grid gap-3">
                <legend className="mb-3 text-sm font-medium">Roles</legend>
                {roles.length === 0 ? (
                    <p className="text-sm text-muted-foreground">
                        No roles have been created yet.
                    </p>
                ) : (
                    <CheckboxList
                        name="roles"
                        options={roles.map((role) => ({
                            value: String(role.id),
                            label: role.name,
                            description: role.assignable
                                ? undefined
                                : 'Has permissions you do not hold',
                            disabled: !role.assignable,
                        }))}
                        defaultValues={defaults.roles.map(String)}
                    />
                )}
                <InputError message={errors.roles} />
            </fieldset>
        </>
    );
}
