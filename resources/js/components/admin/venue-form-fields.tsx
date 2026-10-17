import InputError from '@/components/input-error';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';

export type VenueFormDefaults = {
    name: string;
    address: string | null;
    capacity: number | null;
    notes: string | null;
};

export default function VenueFormFields({
    defaults,
    errors,
}: {
    defaults: VenueFormDefaults;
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
                <Label htmlFor="address">Address</Label>
                <Textarea
                    id="address"
                    name="address"
                    rows={3}
                    defaultValue={defaults.address ?? ''}
                    required
                />
                <p className="text-sm text-muted-foreground">
                    Shown on the public website.
                </p>
                <InputError message={errors.address} />
            </div>

            <div className="grid gap-2">
                <Label htmlFor="capacity">Capacity</Label>
                <Input
                    id="capacity"
                    name="capacity"
                    type="number"
                    inputMode="numeric"
                    min="1"
                    defaultValue={defaults.capacity ?? ''}
                    required
                />
                <p className="text-sm text-muted-foreground">
                    The number of tickets sold for each screening, unless the
                    screening sets its own.
                </p>
                <InputError message={errors.capacity} />
            </div>

            <div className="grid gap-2">
                <Label htmlFor="notes">Notes</Label>
                <Textarea
                    id="notes"
                    name="notes"
                    rows={4}
                    defaultValue={defaults.notes ?? ''}
                />
                <p className="text-sm text-muted-foreground">
                    For volunteers only, such as access instructions or key
                    holders. Never shown publicly.
                </p>
                <InputError message={errors.notes} />
            </div>
        </>
    );
}
