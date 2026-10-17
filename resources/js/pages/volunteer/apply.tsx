import { Form } from '@inertiajs/react';
import VolunteerController from '@/actions/App/Http/Controllers/VolunteerController';
import PublicLayout from '@/components/public-layout';
import Seo from '@/components/seo';

type Role = {
    id: number;
    title: string;
    need: string | null;
    commitment: string | null;
    blurb: string | null;
    urgent: boolean;
};

type Applicant = {
    name: string;
    email: string;
    phone: string | null;
};

const fieldStyle = {
    width: '100%',
    padding: '10px 12px',
    borderRadius: 8,
    border: '1px solid rgba(0,0,0,.2)',
    background: 'white',
    font: 'inherit',
};

const labelStyle = { display: 'grid', gap: 6, fontWeight: 600 } as const;

function Error({ message }: { message?: string }) {
    return message ? (
        <p
            role="alert"
            style={{ color: '#b42318', margin: 0, fontWeight: 400 }}
        >
            {message}
        </p>
    ) : null;
}

export default function Apply({
    roles,
    selectedRole,
    applicant,
    submitted,
}: {
    roles: Role[];
    selectedRole: number | null;
    applicant: Applicant | null;
    submitted: boolean;
}) {
    return (
        <PublicLayout>
            <Seo
                title="Volunteer with us"
                description="Help run Epping at the Movies, the community cinema at Epping Town Hall. See the volunteer roles we need and apply online."
            />
            <div style={{ maxWidth: 720 }}>
                <h1
                    style={{
                        fontFamily: 'var(--font-display)',
                        fontWeight: 700,
                        fontSize: 'clamp(2.2rem, 5vw, 3.4rem)',
                        margin: '0 0 16px',
                    }}
                >
                    Volunteer with us
                </h1>

                {submitted ? (
                    <div role="status">
                        <p style={{ fontSize: '1.125rem' }}>
                            Thank you! We've emailed you to confirm, and one of
                            our volunteer coordinators will be in touch soon.
                        </p>
                    </div>
                ) : roles.length === 0 ? (
                    <p style={{ fontSize: '1.125rem' }}>
                        We're not looking for new volunteers right now. Please
                        check back soon.
                    </p>
                ) : (
                    <>
                        <p style={{ fontSize: '1.125rem', marginBottom: 32 }}>
                            Every screening is put on by volunteers. Choose the
                            roles you'd like to help with and tell us a little
                            about yourself.
                        </p>

                        <Form
                            {...VolunteerController.store.form()}
                            style={{ display: 'grid', gap: 24 }}
                        >
                            {({ processing, errors }) => (
                                <>
                                    <fieldset
                                        style={{
                                            border: 0,
                                            padding: 0,
                                            margin: 0,
                                            display: 'grid',
                                            gap: 12,
                                        }}
                                    >
                                        <legend
                                            style={{
                                                fontWeight: 700,
                                                fontSize: '1.25rem',
                                                marginBottom: 12,
                                            }}
                                        >
                                            Which roles interest you?
                                        </legend>
                                        {roles.map((role) => (
                                            <label
                                                key={role.id}
                                                style={{
                                                    display: 'flex',
                                                    gap: 12,
                                                    padding: 16,
                                                    borderRadius: 12,
                                                    border: '1px solid rgba(0,0,0,.12)',
                                                    background: 'white',
                                                    cursor: 'pointer',
                                                }}
                                            >
                                                <input
                                                    type="checkbox"
                                                    name="roles[]"
                                                    value={role.id}
                                                    defaultChecked={
                                                        role.id === selectedRole
                                                    }
                                                    style={{ marginTop: 4 }}
                                                />
                                                <span
                                                    style={{
                                                        display: 'grid',
                                                        gap: 4,
                                                    }}
                                                >
                                                    <strong>
                                                        {role.title}
                                                        {role.urgent &&
                                                            ' · Urgently needed'}
                                                    </strong>
                                                    {role.blurb && (
                                                        <span>
                                                            {role.blurb}
                                                        </span>
                                                    )}
                                                    {role.commitment && (
                                                        <span
                                                            style={{
                                                                color: 'var(--ink-500)',
                                                            }}
                                                        >
                                                            {role.commitment}
                                                        </span>
                                                    )}
                                                </span>
                                            </label>
                                        ))}
                                        <Error
                                            message={
                                                errors.roles ??
                                                errors['roles.0']
                                            }
                                        />
                                    </fieldset>

                                    <label style={labelStyle}>
                                        Your name
                                        <input
                                            name="name"
                                            defaultValue={applicant?.name ?? ''}
                                            autoComplete="name"
                                            required
                                            style={fieldStyle}
                                        />
                                        <Error message={errors.name} />
                                    </label>

                                    <label style={labelStyle}>
                                        Email address
                                        <input
                                            name="email"
                                            type="email"
                                            defaultValue={
                                                applicant?.email ?? ''
                                            }
                                            readOnly={applicant !== null}
                                            autoComplete="email"
                                            required
                                            style={fieldStyle}
                                        />
                                        <Error message={errors.email} />
                                    </label>

                                    <label style={labelStyle}>
                                        Phone number (optional)
                                        <input
                                            name="phone"
                                            type="tel"
                                            defaultValue={
                                                applicant?.phone ?? ''
                                            }
                                            autoComplete="tel"
                                            style={fieldStyle}
                                        />
                                        <Error message={errors.phone} />
                                    </label>

                                    <label style={labelStyle}>
                                        Anything we should know? (optional)
                                        <textarea
                                            name="message"
                                            rows={4}
                                            style={fieldStyle}
                                        />
                                        <Error message={errors.message} />
                                    </label>

                                    {/* Hidden from people; bots that fill it in are ignored. */}
                                    <div
                                        aria-hidden="true"
                                        style={{
                                            position: 'absolute',
                                            left: '-10000px',
                                        }}
                                    >
                                        <label>
                                            Website
                                            <input
                                                name="website"
                                                type="text"
                                                tabIndex={-1}
                                                autoComplete="off"
                                            />
                                        </label>
                                    </div>

                                    <button
                                        type="submit"
                                        className="eatm-btn eatm-btn-marquee"
                                        disabled={processing}
                                        style={{ justifySelf: 'start' }}
                                    >
                                        Send my application
                                    </button>
                                </>
                            )}
                        </Form>
                    </>
                )}
            </div>
        </PublicLayout>
    );
}
