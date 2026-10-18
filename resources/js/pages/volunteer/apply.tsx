import { Form } from '@inertiajs/react';
import VolunteerController from '@/actions/App/Http/Controllers/VolunteerController';
import {
    checkboxStyle,
    ErrorSummary,
    Field,
    FieldError,
    fieldStyle,
} from '@/components/public-form';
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
                            noValidate
                            style={{ display: 'grid', gap: 28 }}
                        >
                            {({ processing, errors }) => {
                                const rolesError =
                                    errors.roles ?? errors['roles.0'];

                                return (
                                    <>
                                        <ErrorSummary
                                            errors={{
                                                ...errors,
                                                roles: rolesError,
                                            }}
                                            fields={{
                                                roles: `role-${roles[0].id}`,
                                                name: 'name',
                                                email: 'email',
                                                phone: 'phone',
                                                message: 'message',
                                            }}
                                        />

                                        <fieldset
                                            aria-describedby={
                                                rolesError
                                                    ? 'roles-error'
                                                    : undefined
                                            }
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
                                                Which roles interest you?{' '}
                                                <span
                                                    style={{ fontWeight: 400 }}
                                                >
                                                    (choose at least one)
                                                </span>
                                            </legend>
                                            {rolesError && (
                                                <FieldError
                                                    id="roles-error"
                                                    message={rolesError}
                                                />
                                            )}
                                            {roles.map((role) => (
                                                <label
                                                    key={role.id}
                                                    htmlFor={`role-${role.id}`}
                                                    style={{
                                                        display: 'flex',
                                                        gap: 14,
                                                        padding: 16,
                                                        borderRadius: 12,
                                                        border: '2px solid var(--cream-300)',
                                                        background: 'white',
                                                        cursor: 'pointer',
                                                    }}
                                                >
                                                    <input
                                                        id={`role-${role.id}`}
                                                        type="checkbox"
                                                        name="roles[]"
                                                        value={role.id}
                                                        defaultChecked={
                                                            role.id ===
                                                            selectedRole
                                                        }
                                                        style={checkboxStyle}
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
                                                                {
                                                                    role.commitment
                                                                }
                                                            </span>
                                                        )}
                                                    </span>
                                                </label>
                                            ))}
                                        </fieldset>

                                        <Field
                                            id="name"
                                            label="Your name"
                                            required
                                            error={errors.name}
                                        >
                                            {(input) => (
                                                <input
                                                    {...input}
                                                    name="name"
                                                    defaultValue={
                                                        applicant?.name ?? ''
                                                    }
                                                    autoComplete="name"
                                                    style={fieldStyle}
                                                />
                                            )}
                                        </Field>

                                        <Field
                                            id="email"
                                            label="Email address"
                                            required
                                            hint={
                                                applicant
                                                    ? "This is the address you're signed in with."
                                                    : undefined
                                            }
                                            error={errors.email}
                                        >
                                            {(input) => (
                                                <input
                                                    {...input}
                                                    name="email"
                                                    type="email"
                                                    defaultValue={
                                                        applicant?.email ?? ''
                                                    }
                                                    readOnly={
                                                        applicant !== null
                                                    }
                                                    autoComplete="email"
                                                    spellCheck={false}
                                                    style={fieldStyle}
                                                />
                                            )}
                                        </Field>

                                        <Field
                                            id="phone"
                                            label="Phone number"
                                            error={errors.phone}
                                        >
                                            {(input) => (
                                                <input
                                                    {...input}
                                                    name="phone"
                                                    type="tel"
                                                    defaultValue={
                                                        applicant?.phone ?? ''
                                                    }
                                                    autoComplete="tel"
                                                    style={fieldStyle}
                                                />
                                            )}
                                        </Field>

                                        <Field
                                            id="message"
                                            label="Anything we should know?"
                                            error={errors.message}
                                        >
                                            {(input) => (
                                                <textarea
                                                    {...input}
                                                    name="message"
                                                    rows={5}
                                                    style={fieldStyle}
                                                />
                                            )}
                                        </Field>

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
                                            {processing
                                                ? 'Sending…'
                                                : 'Send my application'}
                                        </button>
                                    </>
                                );
                            }}
                        </Form>
                    </>
                )}
            </div>
        </PublicLayout>
    );
}
