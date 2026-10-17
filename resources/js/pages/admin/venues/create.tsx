import { Form, Head } from '@inertiajs/react';
import VenueController from '@/actions/App/Http/Controllers/Admin/VenueController';
import VenueFormFields from '@/components/admin/venue-form-fields';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { create, index } from '@/routes/admin/venues';

export default function CreateVenue() {
    return (
        <>
            <Head title="Add venue" />
            <div className="max-w-xl p-4">
                <Heading title="Add venue" />
                <Form {...VenueController.store.form()} className="space-y-6">
                    {({ processing, errors }) => (
                        <>
                            <VenueFormFields
                                defaults={{
                                    name: '',
                                    address: null,
                                    capacity: null,
                                    notes: null,
                                }}
                                errors={errors}
                            />
                            <Button disabled={processing}>Add venue</Button>
                        </>
                    )}
                </Form>
            </div>
        </>
    );
}

CreateVenue.layout = {
    breadcrumbs: [
        { title: 'Venues', href: index() },
        { title: 'Add venue', href: create() },
    ],
};
