import { Head } from '@inertiajs/react';
import PostForm from '@/components/admin/post-form';
import type { PostFormValues } from '@/components/admin/post-form';
import Heading from '@/components/heading';
import { index, update } from '@/routes/admin/news';
import type { PublishingStatus } from '@/types';

export default function EditPost({
    post,
}: {
    post: PostFormValues & { id: number; status: PublishingStatus };
}) {
    return (
        <>
            <Head title={`Edit ${post.title}`} />
            <div className="max-w-3xl p-4">
                <Heading
                    title={`Edit ${post.title}`}
                    description={
                        post.status === 'approved'
                            ? 'This post is approved, so changes go live straight away once it has been announced.'
                            : undefined
                    }
                />
                <PostForm
                    initialValues={post}
                    url={update.url(post.id)}
                    isUpdate
                    submitLabel="Save"
                    contentRequired={post.status !== 'draft'}
                />
            </div>
        </>
    );
}

EditPost.layout = {
    breadcrumbs: [{ title: 'News', href: index() }],
};
