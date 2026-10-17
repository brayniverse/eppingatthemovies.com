import { Head } from '@inertiajs/react';
import SponsorController from '@/actions/App/Http/Controllers/Admin/SponsorController';
import ConfirmDelete from '@/components/admin/confirm-delete';
import SponsorForm from '@/components/admin/sponsor-form';
import type { SponsorFormValues } from '@/components/admin/sponsor-form';
import Heading from '@/components/heading';
import { index, update } from '@/routes/admin/sponsors';

export default function EditSponsor({
    sponsor,
}: {
    sponsor: SponsorFormValues & { id: number };
}) {
    return (
        <>
            <Head title={`Edit ${sponsor.name}`} />
            <div className="max-w-xl space-y-10 p-4">
                <div>
                    <Heading title={`Edit ${sponsor.name}`} />
                    <SponsorForm
                        initialValues={sponsor}
                        url={update.url(sponsor.id)}
                        isUpdate
                        submitLabel="Save"
                    />
                </div>
                <div className="space-y-4">
                    <Heading
                        variant="small"
                        title="Remove sponsor"
                        description="To take them off the website temporarily, untick “Show on the website” instead."
                    />
                    <ConfirmDelete
                        form={SponsorController.destroy.form(sponsor.id)}
                        label="Remove sponsor"
                        title={`Remove ${sponsor.name}?`}
                        description="Their details and logo will be deleted."
                    />
                </div>
            </div>
        </>
    );
}

EditSponsor.layout = {
    breadcrumbs: [{ title: 'Sponsors', href: index() }],
};
