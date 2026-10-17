import { Head } from '@inertiajs/react';
import ScreeningController from '@/actions/App/Http/Controllers/Admin/ScreeningController';
import ScreeningForm from '@/components/admin/screening-form';
import Heading from '@/components/heading';
import { index } from '@/routes/admin/programme';
import type {
    ScreeningFormValues,
    PublishingStatus,
    VenueOption,
} from '@/types';

export default function EditScreening({
    screening,
    venues,
}: {
    screening: ScreeningFormValues & { id: number; status: PublishingStatus };
    venues: VenueOption[];
}) {
    return (
        <>
            <Head title={`Edit ${screening.title}`} />
            <div className="max-w-3xl p-4">
                <Heading
                    title={`Edit ${screening.title}`}
                    description={
                        screening.status === 'approved'
                            ? 'This screening is approved, so changes go live straight away once it has been announced.'
                            : undefined
                    }
                />
                <ScreeningForm
                    initialValues={screening}
                    venues={venues}
                    action={ScreeningController.update(screening.id)}
                    submitLabel="Save"
                    detailsRequired={screening.status !== 'draft'}
                />
            </div>
        </>
    );
}

EditScreening.layout = {
    breadcrumbs: [{ title: 'Programme', href: index() }],
};
