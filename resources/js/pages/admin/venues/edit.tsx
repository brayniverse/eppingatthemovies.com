import { Form, Head } from '@inertiajs/react';
import VenueController from '@/actions/App/Http/Controllers/Admin/VenueController';
import ConfirmDelete from '@/components/admin/confirm-delete';
import VenueFormFields from '@/components/admin/venue-form-fields';
import type { VenueFormDefaults } from '@/components/admin/venue-form-fields';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { index } from '@/routes/admin/venues';

export default function EditVenue({
    venue,
    canForceDelete,
}: {
    venue: VenueFormDefaults & { id: number; archived: boolean };
    canForceDelete: boolean;
}) {
    return (
        <>
            <Head title={`Edit ${venue.name}`} />
            <div className="max-w-xl space-y-10 p-4">
                <div>
                    <Heading
                        title={`Edit ${venue.name}`}
                        description={
                            venue.archived
                                ? 'This venue is archived and cannot be chosen for new screenings.'
                                : undefined
                        }
                    />
                    <Form
                        {...VenueController.update.form(venue.id)}
                        options={{ preserveScroll: true }}
                        className="space-y-6"
                    >
                        {({ processing, errors }) => (
                            <>
                                <VenueFormFields
                                    defaults={venue}
                                    errors={errors}
                                />
                                <Button disabled={processing}>Save</Button>
                            </>
                        )}
                    </Form>
                </div>

                <div className="space-y-4">
                    {venue.archived ? (
                        <>
                            <Heading
                                variant="small"
                                title="Restore venue"
                                description="Make this venue available for screenings again."
                            />
                            <Form {...VenueController.restore.form(venue.id)}>
                                {({ processing }) => (
                                    <Button
                                        variant="secondary"
                                        disabled={processing}
                                    >
                                        Restore venue
                                    </Button>
                                )}
                            </Form>
                        </>
                    ) : (
                        <>
                            <Heading
                                variant="small"
                                title="Archive venue"
                                description="Hide this venue from the screening form. Existing screenings keep it."
                            />
                            <ConfirmDelete
                                form={VenueController.destroy.form(venue.id)}
                                label="Archive venue"
                                title={`Archive ${venue.name}?`}
                                description="It will no longer be offered for new screenings. You can restore it later."
                            />
                        </>
                    )}
                </div>

                {canForceDelete && (
                    <div className="space-y-4">
                        <Heading
                            variant="small"
                            title="Delete venue"
                            description="No screening has used this venue, so it can be removed completely."
                        />
                        <ConfirmDelete
                            form={VenueController.forceDestroy.form(venue.id)}
                            label="Delete venue"
                            title={`Delete ${venue.name}?`}
                            description="This cannot be undone."
                        />
                    </div>
                )}
            </div>
        </>
    );
}

EditVenue.layout = {
    breadcrumbs: [{ title: 'Venues', href: index() }],
};
