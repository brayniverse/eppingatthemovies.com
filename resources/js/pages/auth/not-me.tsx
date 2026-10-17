import { Form, Head } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';

type Props = {
    email: string;
    action: string;
};

export default function NotMe({ email, action }: Props) {
    return (
        <>
            <Head title="It wasn't me" />

            <Form action={action} method="post" className="space-y-6">
                {({ processing }) => (
                    <>
                        <p className="text-center">
                            We will stop emailing{' '}
                            <span className="font-medium">{email}</span> when
                            someone tries to sign in with it.
                        </p>
                        <Button
                            type="submit"
                            className="w-full"
                            disabled={processing}
                        >
                            {processing && <Spinner />}
                            Stop these emails
                        </Button>
                    </>
                )}
            </Form>
        </>
    );
}

NotMe.layout = {
    title: 'It wasn’t me',
    description: 'Someone tried to sign in with your email address.',
};
