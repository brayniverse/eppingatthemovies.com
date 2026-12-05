import { useForm } from '@inertiajs/react';
import type { FormEvent, ReactNode } from 'react';
import FilmSearch from '@/components/admin/film-search';
import type { FilmDetails } from '@/components/admin/film-search';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import type { ScreeningFormValues, VenueOption } from '@/types';
import type { RouteDefinition } from '@/wayfinder';

type FieldName = keyof ScreeningFormValues;
type FormData = Record<FieldName, string>;

function toFormData(values: ScreeningFormValues): FormData {
    return Object.fromEntries(
        Object.entries(values).map(([key, value]) => [
            key,
            value === null ? '' : String(value),
        ]),
    ) as FormData;
}

function Field({
    name,
    label,
    error,
    hint,
    children,
}: {
    name: FieldName;
    label: string;
    error?: string;
    hint?: string;
    children: ReactNode;
}) {
    return (
        <div className="grid gap-2">
            <Label htmlFor={name}>{label}</Label>
            {children}
            {hint && <p className="text-sm text-muted-foreground">{hint}</p>}
            <InputError message={error} />
        </div>
    );
}

export default function ScreeningForm({
    initialValues,
    venues,
    action,
    submitLabel,
    detailsRequired,
}: {
    initialValues: ScreeningFormValues;
    venues: VenueOption[];
    action: RouteDefinition<'post' | 'put'>;
    submitLabel: string;
    detailsRequired: boolean;
}) {
    const form = useForm<FormData>(toFormData(initialValues));
    const selectedVenue = venues.find(
        (venue) => String(venue.id) === form.data.venue_id,
    );

    function input(name: FieldName, props: React.ComponentProps<'input'> = {}) {
        return (
            <Input
                id={name}
                name={name}
                value={form.data[name]}
                onChange={(event) => form.setData(name, event.target.value)}
                {...props}
            />
        );
    }

    function copyFilm(film: FilmDetails) {
        form.setData((data) => ({
            ...data,
            tmdb_id: String(film.tmdb_id),
            imdb_id: film.imdb_id ?? '',
            title: film.title,
            year: film.year ? String(film.year) : '',
            runtime: film.runtime ? String(film.runtime) : '',
            synopsis: film.synopsis ?? '',
            certificate: film.certificate ?? '',
            director: film.director ?? '',
            cast: film.cast.join(', '),
            poster_url: film.poster_url ?? '',
            backdrop_url: film.backdrop_url ?? '',
        }));
    }

    function submit(event: FormEvent) {
        event.preventDefault();
        form.submit(action, { preserveScroll: true });
    }

    const requiredHint = detailsRequired
        ? undefined
        : 'Can be left blank while this is a draft.';

    return (
        <form onSubmit={submit} className="space-y-8">
            <FilmSearch onSelect={copyFilm} />

            <section className="space-y-6">
                <h3 className="font-medium">Film</h3>
                <Field name="title" label="Title" error={form.errors.title}>
                    {input('title', { required: true })}
                </Field>
                <div className="grid gap-6 sm:grid-cols-3">
                    <Field
                        name="director"
                        label="Director"
                        error={form.errors.director}
                    >
                        {input('director')}
                    </Field>
                    <Field name="year" label="Year" error={form.errors.year}>
                        {input('year', {
                            type: 'number',
                            inputMode: 'numeric',
                        })}
                    </Field>
                    <Field
                        name="runtime"
                        label="Runtime (minutes)"
                        error={form.errors.runtime}
                    >
                        {input('runtime', {
                            type: 'number',
                            inputMode: 'numeric',
                        })}
                    </Field>
                </div>
                <div className="grid gap-6 sm:grid-cols-3">
                    <Field
                        name="certificate"
                        label="Certificate"
                        error={form.errors.certificate}
                    >
                        {input('certificate')}
                    </Field>
                    <div className="sm:col-span-2">
                        <Field
                            name="cast"
                            label="Cast"
                            error={form.errors.cast}
                            hint="Separate names with commas."
                        >
                            {input('cast')}
                        </Field>
                    </div>
                </div>
                <Field
                    name="accompaniment"
                    label="Live accompaniment"
                    error={form.errors.accompaniment}
                    hint="Who plays live with the film, such as a pianist for a silent film. Leave blank if no one does."
                >
                    {input('accompaniment')}
                </Field>
                <Field
                    name="synopsis"
                    label="Synopsis"
                    error={form.errors.synopsis}
                >
                    <Textarea
                        id="synopsis"
                        name="synopsis"
                        rows={4}
                        value={form.data.synopsis}
                        onChange={(event) =>
                            form.setData('synopsis', event.target.value)
                        }
                    />
                </Field>
                <div className="grid gap-6 sm:grid-cols-2">
                    <Field
                        name="poster_url"
                        label="Poster image URL"
                        error={form.errors.poster_url}
                    >
                        {input('poster_url', { type: 'url' })}
                    </Field>
                    <Field
                        name="backdrop_url"
                        label="Backdrop image URL"
                        error={form.errors.backdrop_url}
                    >
                        {input('backdrop_url', { type: 'url' })}
                    </Field>
                </div>
            </section>

            <section className="space-y-6">
                <h3 className="font-medium">Screening</h3>
                <div className="grid gap-6 sm:grid-cols-2">
                    <Field
                        name="starts_at"
                        label="Date and time"
                        error={form.errors.starts_at}
                        hint={requiredHint ?? 'UK time.'}
                    >
                        {input('starts_at', {
                            type: 'datetime-local',
                            required: detailsRequired,
                        })}
                    </Field>
                    <Field
                        name="venue_id"
                        label="Venue"
                        error={form.errors.venue_id}
                        hint={requiredHint}
                    >
                        <select
                            id="venue_id"
                            name="venue_id"
                            value={form.data.venue_id}
                            onChange={(event) =>
                                form.setData('venue_id', event.target.value)
                            }
                            required={detailsRequired}
                            className="h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm shadow-xs"
                        >
                            <option value="">Choose a venue</option>
                            {venues.map((venue) => (
                                <option key={venue.id} value={venue.id}>
                                    {venue.name}
                                </option>
                            ))}
                        </select>
                    </Field>
                </div>
                <div className="grid gap-6 sm:grid-cols-2">
                    <Field
                        name="adult_price"
                        label="Adult price (£)"
                        error={form.errors.adult_price}
                        hint={requiredHint}
                    >
                        {input('adult_price', {
                            type: 'number',
                            step: '0.01',
                            min: '0',
                            required: detailsRequired,
                        })}
                    </Field>
                    <Field
                        name="child_price"
                        label="Child price (£)"
                        error={form.errors.child_price}
                        hint="Leave blank if there are no child tickets."
                    >
                        {input('child_price', {
                            type: 'number',
                            step: '0.01',
                            min: '0.01',
                        })}
                    </Field>
                </div>
                <div className="grid gap-6 sm:grid-cols-2">
                    <Field
                        name="doors_open_minutes_before"
                        label="Doors open (minutes before)"
                        error={form.errors.doors_open_minutes_before}
                        hint="Leave blank for 30 minutes."
                    >
                        {input('doors_open_minutes_before', {
                            type: 'number',
                            inputMode: 'numeric',
                            min: '0',
                            max: '240',
                        })}
                    </Field>
                    <Field
                        name="price_note"
                        label="Price note"
                        error={form.errors.price_note}
                        hint="Shown beside the price. Leave blank for “No booking fee”."
                    >
                        {input('price_note', { maxLength: 100 })}
                    </Field>
                </div>
                <Field
                    name="capacity"
                    label="Capacity"
                    error={form.errors.capacity}
                    hint={
                        selectedVenue
                            ? `Leave blank to use ${selectedVenue.name}'s capacity of ${selectedVenue.capacity}. Adult and child tickets share it.`
                            : "Leave blank to use the venue's capacity. Adult and child tickets share it."
                    }
                >
                    {input('capacity', {
                        type: 'number',
                        inputMode: 'numeric',
                        min: '1',
                        placeholder: selectedVenue
                            ? `${selectedVenue.capacity}, from ${selectedVenue.name}`
                            : undefined,
                    })}
                </Field>
            </section>

            <section className="space-y-6">
                <h3 className="font-medium">Publishing</h3>
                <Field
                    name="visible_after"
                    label="Announce on"
                    error={form.errors.visible_after}
                    hint="UK time. Once approved, the screening appears on the website from this moment. Leave blank to announce as soon as it is approved."
                >
                    {input('visible_after', { type: 'datetime-local' })}
                </Field>
            </section>

            <Button disabled={form.processing}>{submitLabel}</Button>
        </form>
    );
}
