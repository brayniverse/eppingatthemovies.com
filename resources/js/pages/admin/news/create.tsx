import { Head } from '@inertiajs/react';
import PostForm from '@/components/admin/post-form';
import Heading from '@/components/heading';
import { create, index, store } from '@/routes/admin/news';

export default function CreatePost() {
    return (
        <>
            <Head title="New post" />
            <div className="max-w-3xl p-4">
                <Heading
                    title="New post"
                    description="Saved as a draft. Nothing appears on the website until it is approved."
                />
                <PostForm
                    initialValues={{
                        title: null,
                        slug: null,
                        slug_locked: false,
                        summary: null,
                        content: null,
                        visible_after: null,
                        cover_image_url: null,
                    }}
                    url={store.url()}
                    isUpdate={false}
                    submitLabel="Save draft"
                    contentRequired={false}
                />
            </div>
        </>
    );
}

CreatePost.layout = {
    breadcrumbs: [
        { title: 'News', href: index() },
        { title: 'New post', href: create() },
    ],
};
