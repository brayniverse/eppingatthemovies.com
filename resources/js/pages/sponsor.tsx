import { Form } from '@inertiajs/react';
import SponsorController from '@/actions/App/Http/Controllers/SponsorController';
import { ErrorSummary, Field, fieldStyle } from '@/components/public-form';
import PublicLayout from '@/components/public-layout';
import Seo from '@/components/seo';
import SponsorCard from '@/components/sponsor-card';
import type { Sponsor } from '@/components/sponsor-card';
import { sponsor } from '@/content/sponsor';

const paragraphStyle = {
    fontSize: '1.1875rem',
    lineHeight: 1.6,
    color: 'var(--ink-700)',
    maxWidth: '62ch',
};

const headingStyle = {
    fontFamily: 'var(--font-display)',
    fontWeight: 700,
    fontSize: 'clamp(1.5rem, 3vw, 2rem)',
    margin: '48px 0 16px',
};

export default function SponsorPage({
    sponsors,
    submitted,
}: {
    sponsors: Sponsor[];
    submitted: boolean;
}) {
    return (
        <PublicLayout>
            <Seo
                title="Become a sponsor"
                description="Support Epping at the Movies, the volunteer-run community cinema at Epping Town Hall. Find out how local businesses and people can sponsor screenings."
            />
            <h1
                style={{
                    fontFamily: 'var(--font-display)',
                    fontWeight: 700,
                    fontSize: 'clamp(2.2rem, 5vw, 3.4rem)',
                    margin: '0 0 24px',
                }}
            >
                Become a sponsor
            </h1>
            <p style={paragraphStyle}>{sponsor.intro}</p>
            <p style={paragraphStyle}>{sponsor.why}</p>

            <h2 style={headingStyle}>Ways to help</h2>
            <div
                style={{
                    display: 'grid',
                    gridTemplateColumns: 'repeat(auto-fit, minmax(220px, 1fr))',
                    gap: 16,
                    maxWidth: 900,
                }}
            >
                {sponsor.ways.map((way) => (
                    <div
                        key={way.title}
                        style={{
                            padding: 20,
                            borderRadius: 12,
                            border: '1px solid rgba(0,0,0,.12)',
                            background: 'white',
                        }}
                    >
                        <h3 style={{ margin: '0 0 8px', fontSize: '1.125rem' }}>
                            {way.title}
                        </h3>
                        <p style={{ margin: 0, color: 'var(--ink-700)' }}>
                            {way.description}
                        </p>
                    </div>
                ))}
            </div>

            {sponsors.length > 0 && (
                <>
                    <h2 style={headingStyle}>Our sponsors</h2>
                    <div
                        style={{
                            display: 'grid',
                            gridTemplateColumns:
                                'repeat(auto-fit, minmax(200px, 1fr))',
                            gap: 16,
                            maxWidth: 900,
                        }}
                    >
                        {sponsors.map((s) => (
                            <SponsorCard key={s.name} sponsor={s} />
                        ))}
                    </div>
                </>
            )}

            <div style={{ maxWidth: 720 }}>
                <h2 style={headingStyle}>Get in touch</h2>
                {submitted ? (
                    <div role="status">
                        <p style={{ fontSize: '1.125rem' }}>
                            Thank you! We've emailed you to confirm, and one of
                            our team will be in touch soon.
                        </p>
                    </div>
                ) : (
                    <>
                        <p style={{ fontSize: '1.125rem', marginBottom: 32 }}>
                            Tell us a little about yourself or your business and
                            how you'd like to help, and we'll reply by email.
                        </p>

                        <Form
                            {...SponsorController.store.form()}
                            noValidate
                            style={{ display: 'grid', gap: 28 }}
                        >
                            {({ processing, errors }) => (
                                <>
                                    <ErrorSummary
                                        errors={errors}
                                        fields={{
                                            name: 'name',
                                            organisation: 'organisation',
                                            email: 'email',
                                            phone: 'phone',
                                            message: 'message',
                                        }}
                                    />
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
                                                autoComplete="name"
                                                style={fieldStyle}
                                            />
                                        )}
                                    </Field>
                                    <Field
                                        id="organisation"
                                        label="Business or organisation"
                                        error={errors.organisation}
                                    >
                                        {(input) => (
                                            <input
                                                {...input}
                                                name="organisation"
                                                autoComplete="organization"
                                                style={fieldStyle}
                                            />
                                        )}
                                    </Field>
                                    <Field
                                        id="email"
                                        label="Email address"
                                        required
                                        error={errors.email}
                                    >
                                        {(input) => (
                                            <input
                                                {...input}
                                                name="email"
                                                type="email"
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
                                                autoComplete="tel"
                                                style={fieldStyle}
                                            />
                                        )}
                                    </Field>
                                    <Field
                                        id="message"
                                        label="How would you like to help?"
                                        required
                                        error={errors.message}
                                    >
                                        {(input) => (
                                            <textarea
                                                {...input}
                                                name="message"
                                                rows={6}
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
                                            : 'Send my enquiry'}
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
