import { Head } from '@inertiajs/react';
import VolunteerApplicationController from '@/actions/App/Http/Controllers/Admin/VolunteerApplicationController';
import DecisionButton from '@/components/admin/decision-button';
import Heading from '@/components/heading';
import { Badge } from '@/components/ui/badge';
import { index } from '@/routes/admin/applications';

type ApplicationDetails = {
    id: number;
    status: 'pending' | 'approved' | 'declined';
    status_label: string;
    name: string;
    email: string;
    phone: string | null;
    message: string | null;
    role: string;
    grants_role: string | null;
    has_account: boolean;
    created_at: string;
    decision_message: string | null;
    decided_by: string | null;
    decided_at: string | null;
};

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

export default function ShowApplication({
    application,
}: {
    application: ApplicationDetails;
}) {
    const approveDescription = [
        `${application.name} will join ${application.role}.`,
        application.grants_role
            ? `They will also get the ${application.grants_role} role.`
            : null,
        application.has_account
            ? null
            : 'They will be emailed an invite to set a password.',
    ]
        .filter(Boolean)
        .join(' ');

    return (
        <>
            <Head title={`${application.name} · ${application.role}`} />
            <div className="max-w-2xl space-y-8 p-4">
                <div className="space-y-2">
                    <Badge variant="secondary">
                        {application.status_label}
                    </Badge>
                    <Heading
                        title={application.name}
                        description={`Applied for ${application.role} on ${application.created_at}`}
                    />
                </div>

                <dl className="grid gap-6 sm:grid-cols-2">
                    <Detail label="Email">
                        <a
                            href={`mailto:${application.email}`}
                            className="underline underline-offset-4"
                        >
                            {application.email}
                        </a>
                    </Detail>
                    <Detail label="Phone">{application.phone ?? '—'}</Detail>
                    <Detail label="Account">
                        {application.has_account
                            ? 'Has signed in before'
                            : 'Not set up yet'}
                    </Detail>
                    <Detail label="Admin access">
                        {application.grants_role ?? 'None'}
                    </Detail>
                </dl>

                {application.message && (
                    <div className="space-y-2">
                        <Heading variant="small" title="Their message" />
                        <p className="border-l-2 pl-3 whitespace-pre-line">
                            {application.message}
                        </p>
                    </div>
                )}

                {application.status === 'pending' ? (
                    <div className="flex flex-wrap gap-2">
                        <DecisionButton
                            form={VolunteerApplicationController.approve.form(
                                application.id,
                            )}
                            label="Approve"
                            description={approveDescription}
                        />
                        <DecisionButton
                            form={VolunteerApplicationController.decline.form(
                                application.id,
                            )}
                            label="Decline"
                            description="They will be emailed to say so. Declined applications are deleted after 6 months."
                            destructive
                        />
                    </div>
                ) : (
                    <p className="text-sm text-muted-foreground">
                        {application.status_label} by {application.decided_by}{' '}
                        on {application.decided_at}.
                        {application.decision_message && (
                            <span className="mt-2 block border-l-2 pl-3 whitespace-pre-line">
                                {application.decision_message}
                            </span>
                        )}
                    </p>
                )}
            </div>
        </>
    );
}

ShowApplication.layout = {
    breadcrumbs: [{ title: 'Applications', href: index() }],
};
