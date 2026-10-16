import { Head, Link } from '@inertiajs/react';
import ScreeningController from '@/actions/App/Http/Controllers/Admin/ScreeningController';
import ConfirmDelete from '@/components/admin/confirm-delete';
import ScreeningStatusBadge from '@/components/admin/screening-status-badge';
import TransitionButton from '@/components/admin/transition-button';
import type { TransitionOption } from '@/components/admin/transition-button';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { edit, index } from '@/routes/admin/programme';
import type { ScreeningFormValues, ScreeningStatus } from '@/types';

type ScreeningDetails = ScreeningFormValues & {
    id: number;
    status: ScreeningStatus;
    status_label: string;
    is_public: boolean;
    venue: { name: string; address: string | null } | null;
    missing_details: string[];
};

type HistoryEntry = {
    id: number;
    user: string;
    description: string;
    comment: string | null;
    created_at: string;
};

function formatLocal(value: string | null): string | null {
    if (!value) {
        return null;
    }

    const [date, time] = value.split('T');

    return `${new Date(`${date}T00:00:00`).toLocaleDateString('en-GB', {
        weekday: 'short',
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    })}, ${time}`;
}

function Detail({ label, value }: { label: string; value: string | null }) {
    return (
        <div>
            <dt className="text-sm text-muted-foreground">{label}</dt>
            <dd className="mt-1">{value ?? '—'}</dd>
        </div>
    );
}

export default function ShowScreening({
    screening,
    history,
    transitions,
    can,
}: {
    screening: ScreeningDetails;
    history: HistoryEntry[];
    transitions: TransitionOption[];
    can: { update: boolean; delete: boolean };
}) {
    const publicStatus = screening.is_public
        ? 'Showing on the website'
        : screening.status === 'approved' || screening.status === 'cancelled'
          ? `Appears on the website from ${formatLocal(screening.visible_after)}`
          : 'Not on the website';

    return (
        <>
            <Head title={screening.title ?? 'Screening'} />
            <div className="max-w-3xl space-y-10 p-4">
                <div className="flex flex-wrap items-start justify-between gap-4">
                    <div className="space-y-2">
                        <div className="flex items-center gap-2">
                            <ScreeningStatusBadge
                                status={screening.status}
                                label={screening.status_label}
                            />
                            <span className="text-sm text-muted-foreground">
                                {publicStatus}
                            </span>
                        </div>
                        <Heading
                            title={screening.title ?? 'Untitled screening'}
                        />
                    </div>
                    {can.update && (
                        <Button variant="secondary" asChild>
                            <Link href={edit(screening.id)}>Edit</Link>
                        </Button>
                    )}
                </div>

                {screening.missing_details.length > 0 && (
                    <p className="rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-200">
                        Before this can be submitted or approved, add{' '}
                        {screening.missing_details.join(', ')}.
                    </p>
                )}

                {transitions.length > 0 && (
                    <div className="flex flex-wrap gap-2">
                        {transitions.map((transition) => (
                            <TransitionButton
                                key={transition.value}
                                screeningId={screening.id}
                                transition={transition}
                            />
                        ))}
                    </div>
                )}

                <dl className="grid gap-6 sm:grid-cols-2">
                    <Detail
                        label="Date and time"
                        value={formatLocal(screening.starts_at)}
                    />
                    <Detail
                        label="Venue"
                        value={screening.venue?.name ?? null}
                    />
                    <Detail
                        label="Prices"
                        value={
                            screening.adult_price
                                ? `£${screening.adult_price} adults${screening.child_price ? ` · £${screening.child_price} children` : ''}`
                                : null
                        }
                    />
                    <Detail
                        label="Announce on"
                        value={
                            formatLocal(screening.visible_after) ??
                            'As soon as approved'
                        }
                    />
                    <Detail
                        label="Film"
                        value={
                            [
                                screening.director,
                                screening.year,
                                screening.runtime
                                    ? `${screening.runtime} min`
                                    : null,
                                screening.certificate,
                            ]
                                .filter(Boolean)
                                .join(' · ') || null
                        }
                    />
                    <Detail
                        label="Eventbrite"
                        value={screening.eventbrite_url}
                    />
                </dl>

                {screening.synopsis && (
                    <p className="text-sm leading-relaxed">
                        {screening.synopsis}
                    </p>
                )}

                <section className="space-y-4">
                    <Heading variant="small" title="History" />
                    {history.length === 0 ? (
                        <p className="text-sm text-muted-foreground">
                            No status changes yet.
                        </p>
                    ) : (
                        <ol className="space-y-4">
                            {history.map((entry) => (
                                <li key={entry.id} className="text-sm">
                                    <div>
                                        <span className="font-medium">
                                            {entry.user}
                                        </span>{' '}
                                        {entry.description}
                                        <span className="text-muted-foreground">
                                            {' '}
                                            · {entry.created_at}
                                        </span>
                                    </div>
                                    {entry.comment && (
                                        <p className="mt-1 border-l-2 pl-3 whitespace-pre-line text-muted-foreground">
                                            {entry.comment}
                                        </p>
                                    )}
                                </li>
                            ))}
                        </ol>
                    )}
                </section>

                {can.delete && (
                    <div className="space-y-4">
                        <Heading
                            variant="small"
                            title="Delete draft"
                            description="Remove this draft from the programme."
                        />
                        <ConfirmDelete
                            form={ScreeningController.destroy.form(
                                screening.id,
                            )}
                            label="Delete draft"
                            title="Delete this draft?"
                            description="It will be removed from the programme."
                        />
                    </div>
                )}
            </div>
        </>
    );
}

ShowScreening.layout = {
    breadcrumbs: [{ title: 'Programme', href: index() }],
};
