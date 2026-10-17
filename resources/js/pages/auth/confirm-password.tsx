import { Form, Head } from '@inertiajs/react';
import InputError from '@/components/input-error';
import PasswordInput from '@/components/password-input';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { link, store } from '@/routes/password/confirm';

type Props = {
    hasPassword: boolean;
    status?: string;
};

export default function ConfirmPassword({ hasPassword, status }: Props) {
    if (!hasPassword) {
        return (
            <>
                <Head title="Confirm it's you" />

                {status && (
                    <div className="mb-4 text-center text-sm font-medium text-green-600">
                        {status}
                    </div>
                )}

                <Form {...link.form()} className="space-y-6">
                    {({ processing }) => (
                        <>
                            <p className="text-center text-sm text-muted-foreground">
                                You have not set a password, so we will email
                                you a link instead. Open it to carry on.
                            </p>
                            <Button
                                className="w-full"
                                disabled={processing}
                                data-test="email-confirmation-link-button"
                            >
                                {processing && <Spinner />}
                                Email me a link
                            </Button>
                        </>
                    )}
                </Form>
            </>
        );
    }

    return (
        <>
            <Head title="Confirm password" />

            <Form {...store.form()} resetOnSuccess={['password']}>
                {({ processing, errors }) => (
                    <div className="space-y-6">
                        <div className="grid gap-2">
                            <Label htmlFor="password">Password</Label>
                            <PasswordInput
                                id="password"
                                name="password"
                                placeholder="Password"
                                autoComplete="current-password"
                                autoFocus
                            />

                            <InputError message={errors.password} />
                        </div>

                        <div className="flex items-center">
                            <Button
                                className="w-full"
                                disabled={processing}
                                data-test="confirm-password-button"
                            >
                                {processing && <Spinner />}
                                Confirm password
                            </Button>
                        </div>
                    </div>
                )}
            </Form>
        </>
    );
}

ConfirmPassword.layout = {
    title: 'Confirm it’s you',
    description:
        'This is a secure area of the application. Please confirm it’s you before continuing.',
};
