import { Form, Head } from '@inertiajs/react';
import SponsorEnquiryController from '@/actions/App/Http/Controllers/Admin/SponsorEnquiryController';
import ConfirmDelete from '@/components/admin/confirm-delete';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { index } from '@/routes/admin/sponsor-enquiries';

type EnquiryDetails = {
    id: number;
    status: 'new' | 'contacted' | 'closed';
    status_label: string;
    name: string;
    email: string;
    organisation: string | null;
    phone: string | null;
    message: string;
    notes: string | null;
    created_at: string;
    closed_at: string | null;
};

const selectClass =
    'h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm shadow-xs';

function Detail({
    label,
    children,
}: {
    label: string;
    children: React.ReactNode;
}) {
    return (
        <div>
            <dt className="text-sm text-muted-foreground">{label}</dt>
            <dd className="mt-1">{children}</dd>
        </div>
    );
}

export default function ShowSponsorEnquiry({
    enquiry,
    statuses,
    retentionMonths,
}: {
    enquiry: EnquiryDetails;
    statuses: { value: string; label: string }[];
    retentionMonths: number;
}) {
    return (
        <>
            <Head title={`${enquiry.name} · Sponsor enquiry`} />
            <div className="max-w-2xl space-y-8 p-4">
                <div className="space-y-2">
                    <Badge variant="secondary">{enquiry.status_label}</Badge>
                    <Heading
                        title={enquiry.name}
                        description={`Received ${enquiry.created_at}`}
                    />
                </div>

                <dl className="grid gap-6 sm:grid-cols-2">
                    <Detail label="Email">
                        <a
                            href={`mailto:${enquiry.email}`}
                            className="underline underline-offset-4"
                        >
                            {enquiry.email}
                        </a>
                    </Detail>
                    <Detail label="Phone">{enquiry.phone ?? '—'}</Detail>
                    <Detail label="Organisation">
                        {enquiry.organisation ?? '—'}
                    </Detail>
                </dl>

                <div className="space-y-2">
                    <Heading variant="small" title="Their message" />
                    <p className="border-l-2 pl-3 whitespace-pre-line">
                        {enquiry.message}
                    </p>
                </div>

                <Form
                    {...SponsorEnquiryController.update.form(enquiry.id)}
                    options={{ preserveScroll: true }}
                    className="space-y-6"
                >
                    {({ processing, errors }) => (
                        <>
                            <div className="grid gap-2">
                                <Label htmlFor="status">Status</Label>
                                <select
                                    id="status"
                                    name="status"
                                    defaultValue={enquiry.status}
                                    className={selectClass}
                                >
                                    {statuses.map((option) => (
                                        <option
                                            key={option.value}
                                            value={option.value}
                                        >
                                            {option.label}
                                        </option>
                                    ))}
                                </select>
                                <p className="text-sm text-muted-foreground">
                                    {enquiry.closed_at
                                        ? `Closed on ${enquiry.closed_at}. `
                                        : ''}
                                    Closed enquiries are deleted after{' '}
                                    {retentionMonths} months.
                                </p>
                                <InputError message={errors.status} />
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="notes">Internal notes</Label>
                                <Textarea
                                    id="notes"
                                    name="notes"
                                    rows={5}
                                    defaultValue={enquiry.notes ?? ''}
                                />
                                <p className="text-sm text-muted-foreground">
                                    Only seen by the team.
                                </p>
                                <InputError message={errors.notes} />
                            </div>

                            <Button disabled={processing}>Save</Button>
                        </>
                    )}
                </Form>

                <div className="space-y-4">
                    <Heading
                        variant="small"
                        title="Delete enquiry"
                        description="For spam, or when someone asks for their details to be removed."
                    />
                    <ConfirmDelete
                        form={SponsorEnquiryController.destroy.form(enquiry.id)}
                        label="Delete enquiry"
                        title={`Delete the enquiry from ${enquiry.name}?`}
                        description="Their details, message and your notes will be deleted."
                    />
                </div>
            </div>
        </>
    );
}

ShowSponsorEnquiry.layout = {
    breadcrumbs: [{ title: 'Sponsor enquiries', href: index() }],
};
