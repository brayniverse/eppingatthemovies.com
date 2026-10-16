import { Checkbox } from '@/components/ui/checkbox';
import { Label } from '@/components/ui/label';

type CheckboxListOption = {
    value: string;
    label: string;
    description?: string;
    disabled: boolean;
};

/**
 * A list of checkboxes submitted as `name[]`.
 *
 * Disabled options that are already checked are still submitted, so they are
 * left unchanged rather than removed.
 */
export default function CheckboxList({
    name,
    options,
    defaultValues,
}: {
    name: string;
    options: CheckboxListOption[];
    defaultValues: string[];
}) {
    return (
        <div className="grid gap-3">
            {options.map((option) => {
                const id = `${name}-${option.value}`;
                const checked = defaultValues.includes(option.value);

                return (
                    <div key={option.value} className="flex items-start gap-3">
                        <Checkbox
                            id={id}
                            name={`${name}[]`}
                            value={option.value}
                            defaultChecked={checked}
                            disabled={option.disabled}
                        />
                        {option.disabled && checked && (
                            <input
                                type="hidden"
                                name={`${name}[]`}
                                value={option.value}
                            />
                        )}
                        <div className="grid gap-1">
                            <Label
                                htmlFor={id}
                                className={
                                    option.disabled ? 'opacity-50' : undefined
                                }
                            >
                                {option.label}
                            </Label>
                            {option.description && (
                                <p className="text-sm text-muted-foreground">
                                    {option.description}
                                </p>
                            )}
                        </div>
                    </div>
                );
            })}
        </div>
    );
}
