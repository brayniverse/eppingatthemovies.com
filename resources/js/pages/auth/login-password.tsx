import { Form, Head } from '@inertiajs/react';
import InputError from '@/components/input-error';
import PasswordInput from '@/components/password-input';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { login } from '@/routes';
import { store } from '@/routes/login';
import { store as emailLink } from '@/routes/login/link';
import { request } from '@/routes/password';

type Props = {
    email: string;
    canResetPassword: boolean;
};

export default function LoginPassword({ email, canResetPassword }: Props) {
    return (
        <>
            <Head title="Enter your password" />

            <div className="text-center text-sm text-muted-foreground">
                Signing in as{' '}
                <span className="font-medium text-foreground">{email}</span>.{' '}
                <TextLink href={login()}>Not you?</TextLink>
            </div>

            <Form
                {...store.form()}
                resetOnSuccess={['password']}
                className="flex flex-col gap-6"
            >
                {({ processing, errors }) => (
                    <div className="grid gap-6">
                        <input type="hidden" name="email" value={email} />

                        <div className="grid gap-2">
                            <div className="flex items-center">
                                <Label htmlFor="password">Password</Label>
                                {canResetPassword && (
                                    <TextLink
                                        href={request()}
                                        className="ml-auto text-sm"
                                        tabIndex={5}
                                    >
                                        Forgot password?
                                    </TextLink>
                                )}
                            </div>
                            <PasswordInput
                                id="password"
                                name="password"
                                required
                                autoFocus
                                tabIndex={1}
                                autoComplete="current-password"
                                placeholder="Password"
                            />
                            <InputError
                                message={errors.password ?? errors.email}
                            />
                        </div>

                        <div className="flex items-center space-x-3">
                            <Checkbox
                                id="remember"
                                name="remember"
                                defaultChecked
                                tabIndex={2}
                            />
                            <Label htmlFor="remember">Remember me</Label>
                        </div>

                        <Button
                            type="submit"
                            className="w-full"
                            tabIndex={3}
                            disabled={processing}
                            data-test="login-button"
                        >
                            {processing && <Spinner />}
                            Sign in
                        </Button>
                    </div>
                )}
            </Form>

            <Form {...emailLink.form()} className="text-center">
                {({ processing }) => (
                    <Button
                        type="submit"
                        variant="outline"
                        className="w-full"
                        tabIndex={4}
                        disabled={processing}
                    >
                        {processing && <Spinner />}
                        Email me a sign-in link instead
                    </Button>
                )}
            </Form>
        </>
    );
}

LoginPassword.layout = {
    title: 'Enter your password',
    description: 'Or we can email you a link that signs you in.',
};
