import { Head } from '@inertiajs/react';
import SponsorForm from '@/components/admin/sponsor-form';
import Heading from '@/components/heading';
import { create, index, store } from '@/routes/admin/sponsors';

export default function CreateSponsor() {
    return (
        <>
            <Head title="Add sponsor" />
            <div className="max-w-xl p-4">
                <Heading title="Add sponsor" />
                <SponsorForm
                    initialValues={{
                        name: '',
                        category: null,
                        website_url: null,
                        is_visible: true,
                        logo_url: null,
                    }}
                    url={store.url()}
                    isUpdate={false}
                    submitLabel="Add sponsor"
                />
            </div>
        </>
    );
}

CreateSponsor.layout = {
    breadcrumbs: [
        { title: 'Sponsors', href: index() },
        { title: 'Add sponsor', href: create() },
    ],
};
