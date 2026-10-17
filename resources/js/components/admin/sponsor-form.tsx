import { useForm } from '@inertiajs/react';
import type { FormEvent } from 'react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

export type SponsorFormValues = {
    name: string;
    category: string | null;
    website_url: string | null;
    is_visible: boolean;
    logo_url: string | null;
};

type FormData = {
    name: string;
    category: string;
    website_url: string;
    is_visible: boolean;
    logo: File | null;
    remove_logo: boolean;
    _method?: 'put';
};

export default function SponsorForm({
    initialValues,
    url,
    isUpdate,
    submitLabel,
}: {
    initialValues: SponsorFormValues;
    url: string;
    isUpdate: boolean;
    submitLabel: string;
}) {
    const form = useForm<FormData>({
        name: initialValues.name,
        category: initialValues.category ?? '',
        website_url: initialValues.website_url ?? '',
        is_visible: initialValues.is_visible,
        logo: null,
        remove_logo: false,
        // Files can only be sent with POST, so updates spoof PUT.
        ...(isUpdate ? { _method: 'put' as const } : {}),
    });

    function submit(event: FormEvent) {
        event.preventDefault();
        form.post(url, { forceFormData: true, preserveScroll: true });
    }

    return (
        <form onSubmit={submit} className="space-y-6">
            <div className="grid gap-2">
                <Label htmlFor="name">Name</Label>
                <Input
                    id="name"
                    value={form.data.name}
                    onChange={(event) =>
                        form.setData('name', event.target.value)
                    }
                    required
                />
                <InputError message={form.errors.name} />
            </div>

            <div className="grid gap-2">
                <Label htmlFor="category">Category</Label>
                <Input
                    id="category"
                    value={form.data.category}
                    onChange={(event) =>
                        form.setData('category', event.target.value)
                    }
                    placeholder="For example, Estate Agents"
                />
                <InputError message={form.errors.category} />
            </div>

            <div className="grid gap-2">
                <Label htmlFor="website_url">Website</Label>
                <Input
                    id="website_url"
                    type="url"
                    value={form.data.website_url}
                    onChange={(event) =>
                        form.setData('website_url', event.target.value)
                    }
                    placeholder="https://"
                />
                <InputError message={form.errors.website_url} />
            </div>

            <div className="grid gap-2">
                <Label htmlFor="logo">Logo</Label>
                {initialValues.logo_url && !form.data.remove_logo && (
                    <img
                        src={initialValues.logo_url}
                        alt=""
                        className="max-h-24 rounded-md object-contain"
                    />
                )}
                <Input
                    id="logo"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    onChange={(event) =>
                        form.setData('logo', event.target.files?.[0] ?? null)
                    }
                />
                {initialValues.logo_url && (
                    <div className="flex items-center gap-2">
                        <Checkbox
                            id="remove_logo"
                            checked={form.data.remove_logo}
                            onCheckedChange={(checked) =>
                                form.setData('remove_logo', checked === true)
                            }
                        />
                        <Label htmlFor="remove_logo">Remove the logo</Label>
                    </div>
                )}
                <p className="text-sm text-muted-foreground">
                    Optional. Without a logo, the sponsor's name is shown.
                </p>
                <InputError message={form.errors.logo} />
            </div>

            <div className="flex items-center gap-2">
                <Checkbox
                    id="is_visible"
                    checked={form.data.is_visible}
                    onCheckedChange={(checked) =>
                        form.setData('is_visible', checked === true)
                    }
                />
                <Label htmlFor="is_visible">Show on the website</Label>
            </div>

            <Button disabled={form.processing}>{submitLabel}</Button>
        </form>
    );
}
