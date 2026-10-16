import CheckboxList from '@/components/admin/checkbox-list';
import InputError from '@/components/input-error';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { PermissionOption } from '@/types';

export type RoleFormDefaults = {
    name: string;
    permissions: string[];
};

export default function RoleFormFields({
    defaults,
    permissions,
    errors,
}: {
    defaults: RoleFormDefaults;
    permissions: PermissionOption[];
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

            <fieldset className="grid gap-3">
                <legend className="mb-3 text-sm font-medium">
                    Permissions
                </legend>
                <CheckboxList
                    name="permissions"
                    options={permissions.map((permission) => ({
                        value: permission.value,
                        label: permission.label,
                        description: permission.grantable
                            ? permission.value
                            : `${permission.value} · you do not hold this permission`,
                        disabled: !permission.grantable,
                    }))}
                    defaultValues={defaults.permissions}
                />
                <InputError message={errors.permissions} />
            </fieldset>
        </>
    );
}
