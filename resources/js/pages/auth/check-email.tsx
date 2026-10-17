import { Head } from '@inertiajs/react';
import TextLink from '@/components/text-link';
import { login } from '@/routes';

type Props = {
    email: string;
    expiresInMinutes: number;
};

export default function CheckEmail({ email, expiresInMinutes }: Props) {
    return (
        <>
            <Head title="Check your email" />

            <div className="space-y-4 text-center">
                <p>
                    We have sent an email to{' '}
                    <span className="font-medium">{email}</span>. Open it and
                    press <span className="font-medium">Sign me in</span>.
                </p>
                <p className="text-sm text-muted-foreground">
                    The link works for {expiresInMinutes} minutes. If the email
                    has not arrived after a few minutes, check your junk or spam
                    folder.
                </p>
                <TextLink href={login()} className="block text-sm">
                    Use a different email address
                </TextLink>
            </div>
        </>
    );
}

CheckEmail.layout = {
    title: 'Check your email',
    description: 'We have emailed you a link to sign in.',
};
