import InputError from '@/components/input-error';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';

export type VolunteerRoleFormValues = {
    title: string;
    icon: string;
    need: string | null;
    is_urgent: boolean;
    skills: string;
    commitment: string | null;
    blurb: string | null;
    role_id: number | null;
    is_visible: boolean;
    is_accepting_applications: boolean;
};

export type VolunteerRoleFormOptions = {
    icons: { value: string; label: string }[];
    permissionRoles: { id: number; name: string }[];
};

const selectClass =
    'h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm shadow-xs';

function Toggle({
    name,
    label,
    defaultChecked,
}: {
    name: string;
    label: string;
    defaultChecked: boolean;
}) {
    return (
        <div className="flex items-center gap-2">
            <Checkbox
                id={name}
                name={name}
                value="1"
                defaultChecked={defaultChecked}
            />
            <Label htmlFor={name}>{label}</Label>
        </div>
    );
}

export default function VolunteerRoleFormFields({
    defaults,
    options,
    errors,
}: {
    defaults: VolunteerRoleFormValues;
    options: VolunteerRoleFormOptions;
    errors: Record<string, string | undefined>;
}) {
    return (
        <>
            <div className="grid gap-6 sm:grid-cols-3">
                <div className="grid gap-2 sm:col-span-2">
                    <Label htmlFor="title">Title</Label>
                    <Input
                        id="title"
                        name="title"
                        defaultValue={defaults.title}
                        required
                    />
                    <InputError message={errors.title} />
                </div>
                <div className="grid gap-2">
                    <Label htmlFor="icon">Icon</Label>
                    <select
                        id="icon"
                        name="icon"
                        defaultValue={defaults.icon}
                        className={selectClass}
                        required
                    >
                        {options.icons.map((icon) => (
                            <option key={icon.value} value={icon.value}>
                                {icon.label}
                            </option>
                        ))}
                    </select>
                    <InputError message={errors.icon} />
                </div>
            </div>

            <div className="grid gap-6 sm:grid-cols-2">
                <div className="grid gap-2">
                    <Label htmlFor="need">How many are needed</Label>
                    <Input
                        id="need"
                        name="need"
                        defaultValue={defaults.need ?? ''}
                        placeholder="For example, 1 needed"
                    />
                    <InputError message={errors.need} />
                </div>
                <div className="grid gap-2">
                    <Label htmlFor="commitment">Time commitment</Label>
                    <Input
                        id="commitment"
                        name="commitment"
                        defaultValue={defaults.commitment ?? ''}
                        placeholder="For example, On the night, ~5 hrs"
                    />
                    <InputError message={errors.commitment} />
                </div>
            </div>

            <div className="grid gap-2">
                <Label htmlFor="blurb">Description</Label>
                <Textarea
                    id="blurb"
                    name="blurb"
                    rows={3}
                    defaultValue={defaults.blurb ?? ''}
                />
                <InputError message={errors.blurb} />
            </div>

            <div className="grid gap-2">
                <Label htmlFor="skills">Skills</Label>
                <Textarea
                    id="skills"
                    name="skills"
                    rows={3}
                    defaultValue={defaults.skills}
                />
                <p className="text-sm text-muted-foreground">One per line.</p>
                <InputError message={errors.skills} />
            </div>

            <div className="grid gap-2">
                <Label htmlFor="role_id">Admin access</Label>
                <select
                    id="role_id"
                    name="role_id"
                    defaultValue={defaults.role_id ?? ''}
                    className={selectClass}
                >
                    <option value="">None</option>
                    {options.permissionRoles.map((role) => (
                        <option key={role.id} value={role.id}>
                            {role.name}
                        </option>
                    ))}
                </select>
                <p className="text-sm text-muted-foreground">
                    Optionally give people in this volunteer role an admin role,
                    such as access to the programme.
                </p>
                <InputError message={errors.role_id} />
            </div>

            <div className="grid gap-3">
                <Toggle
                    name="is_urgent"
                    label="Mark as urgently needed"
                    defaultChecked={defaults.is_urgent}
                />
                <Toggle
                    name="is_visible"
                    label="Show on the website"
                    defaultChecked={defaults.is_visible}
                />
                <Toggle
                    name="is_accepting_applications"
                    label="Taking applications"
                    defaultChecked={defaults.is_accepting_applications}
                />
            </div>
        </>
    );
}
