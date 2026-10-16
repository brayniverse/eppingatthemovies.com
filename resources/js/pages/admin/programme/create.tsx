import { Head } from '@inertiajs/react';
import ScreeningController from '@/actions/App/Http/Controllers/Admin/ScreeningController';
import ScreeningForm from '@/components/admin/screening-form';
import Heading from '@/components/heading';
import { create, index } from '@/routes/admin/programme';
import type { ScreeningFormValues, VenueOption } from '@/types';

const emptyScreening: ScreeningFormValues = {
    title: null,
    tmdb_id: null,
    imdb_id: null,
    starts_at: null,
    venue_id: null,
    adult_price: null,
    child_price: null,
    visible_after: null,
    director: null,
    year: null,
    runtime: null,
    certificate: null,
    synopsis: null,
    cast: null,
    poster_url: null,
    backdrop_url: null,
    eventbrite_url: null,
};

export default function CreateScreening({ venues }: { venues: VenueOption[] }) {
    return (
        <>
            <Head title="New screening" />
            <div className="max-w-3xl p-4">
                <Heading
                    title="New screening"
                    description="Saved as a draft. Nothing appears on the website until it is approved."
                />
                <ScreeningForm
                    initialValues={emptyScreening}
                    venues={venues}
                    action={ScreeningController.store()}
                    submitLabel="Save draft"
                    detailsRequired={false}
                />
            </div>
        </>
    );
}

CreateScreening.layout = {
    breadcrumbs: [
        { title: 'Programme', href: index() },
        { title: 'New screening', href: create() },
    ],
};
