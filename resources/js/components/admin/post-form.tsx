import { useForm } from '@inertiajs/react';
import type { FormEvent } from 'react';
import MarkdownEditor from '@/components/admin/markdown-editor';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';

export type PostFormValues = {
    title: string | null;
    slug: string | null;
    slug_locked: boolean;
    summary: string | null;
    content: string | null;
    visible_after: string | null;
    cover_image_url: string | null;
};

type FormData = {
    title: string;
    slug: string;
    summary: string;
    content: string;
    visible_after: string;
    cover_image: File | null;
    remove_cover_image: boolean;
    _method?: 'put';
};

export default function PostForm({
    initialValues,
    url,
    isUpdate,
    submitLabel,
    contentRequired,
}: {
    initialValues: PostFormValues;
    url: string;
    isUpdate: boolean;
    submitLabel: string;
    contentRequired: boolean;
}) {
    const form = useForm<FormData>({
        title: initialValues.title ?? '',
        slug: initialValues.slug ?? '',
        summary: initialValues.summary ?? '',
        content: initialValues.content ?? '',
        visible_after: initialValues.visible_after ?? '',
        cover_image: null,
        remove_cover_image: false,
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
                <Label htmlFor="title">Title</Label>
                <Input
                    id="title"
                    value={form.data.title}
                    onChange={(event) =>
                        form.setData('title', event.target.value)
                    }
                    required
                />
                <InputError message={form.errors.title} />
            </div>

            <div className="grid gap-2">
                <Label htmlFor="slug">Web address</Label>
                <div className="flex items-center gap-1 text-sm text-muted-foreground">
                    <span>/news/</span>
                    <Input
                        id="slug"
                        value={form.data.slug}
                        onChange={(event) =>
                            form.setData('slug', event.target.value)
                        }
                        disabled={initialValues.slug_locked}
                        placeholder="Made from the title if left blank"
                    />
                </div>
                {initialValues.slug_locked && (
                    <p className="text-sm text-muted-foreground">
                        Locked because this post has been published, so shared
                        links keep working.
                    </p>
                )}
                <InputError message={form.errors.slug} />
            </div>

            <div className="grid gap-2">
                <Label htmlFor="summary">Summary</Label>
                <Textarea
                    id="summary"
                    rows={2}
                    value={form.data.summary}
                    onChange={(event) =>
                        form.setData('summary', event.target.value)
                    }
                />
                <p className="text-sm text-muted-foreground">
                    One or two sentences shown in news listings.
                </p>
                <InputError message={form.errors.summary} />
            </div>

            <div className="grid gap-2">
                <Label htmlFor="content">Content</Label>
                <MarkdownEditor
                    id="content"
                    value={form.data.content}
                    onChange={(value) => form.setData('content', value)}
                />
                {!contentRequired && (
                    <p className="text-sm text-muted-foreground">
                        Can be left blank while this is a draft.
                    </p>
                )}
                <InputError message={form.errors.content} />
            </div>

            <div className="grid gap-2">
                <Label htmlFor="cover_image">Cover image</Label>
                {initialValues.cover_image_url &&
                    !form.data.remove_cover_image && (
                        <img
                            src={initialValues.cover_image_url}
                            alt=""
                            className="max-h-48 rounded-md object-cover"
                        />
                    )}
                <Input
                    id="cover_image"
                    type="file"
                    accept="image/jpeg,image/png,image/webp"
                    onChange={(event) =>
                        form.setData(
                            'cover_image',
                            event.target.files?.[0] ?? null,
                        )
                    }
                />
                {initialValues.cover_image_url && (
                    <div className="flex items-center gap-2">
                        <Checkbox
                            id="remove_cover_image"
                            checked={form.data.remove_cover_image}
                            onCheckedChange={(checked) =>
                                form.setData(
                                    'remove_cover_image',
                                    checked === true,
                                )
                            }
                        />
                        <Label htmlFor="remove_cover_image">
                            Remove the cover image
                        </Label>
                    </div>
                )}
                <p className="text-sm text-muted-foreground">
                    JPEG, PNG or WebP, up to 5 MB. Large images are resized.
                </p>
                <InputError message={form.errors.cover_image} />
            </div>

            <div className="grid gap-2">
                <Label htmlFor="visible_after">Announce on</Label>
                <Input
                    id="visible_after"
                    type="datetime-local"
                    value={form.data.visible_after}
                    onChange={(event) =>
                        form.setData('visible_after', event.target.value)
                    }
                />
                <p className="text-sm text-muted-foreground">
                    UK time. Once approved, the post appears from this moment.
                    Leave blank to publish as soon as it is approved.
                </p>
                <InputError message={form.errors.visible_after} />
            </div>

            <Button disabled={form.processing}>{submitLabel}</Button>
        </form>
    );
}
