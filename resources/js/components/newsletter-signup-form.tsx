import { Form } from '@inertiajs/react';
import { CheckCircle, Mail } from 'lucide-react';
import NewsletterController from '@/actions/App/Http/Controllers/NewsletterController';

/**
 * The email-only signup for the monthly newsletter. Mailchimp sends the confirmation email,
 * so a successful signup asks people to check their inbox.
 */
export default function NewsletterSignupForm({
    tone = 'light',
}: {
    /** "dark" for the plum homepage band, "light" for cream pages. */
    tone?: 'dark' | 'light';
}) {
    const isDark = tone === 'dark';
    const id = `newsletter-email-${tone}`;

    return (
        <Form
            {...NewsletterController.store.form()}
            noValidate
            options={{ preserveScroll: true, preserveState: true }}
            resetOnSuccess
        >
            {({ processing, errors, wasSuccessful }) =>
                wasSuccessful ? (
                    <div
                        role="status"
                        style={{
                            maxWidth: 520,
                            margin: '0 auto',
                            padding: '20px 24px',
                            background: isDark
                                ? 'rgba(244,184,82,.12)'
                                : 'rgba(244,184,82,.18)',
                            border: '1.5px solid var(--marquee-500)',
                            borderRadius: 'var(--r-md)',
                            color: isDark
                                ? 'var(--cream-50)'
                                : 'var(--ink-900)',
                            fontSize: '1.125rem',
                            display: 'flex',
                            alignItems: 'center',
                            gap: 10,
                            justifyContent: 'center',
                        }}
                    >
                        <CheckCircle
                            size={22}
                            color={
                                isDark
                                    ? 'var(--marquee-500)'
                                    : 'var(--plum-600)'
                            }
                        />
                        Nearly there! Check your inbox and confirm your email to
                        start getting the newsletter.
                    </div>
                ) : (
                    <div style={{ maxWidth: 520, margin: '0 auto' }}>
                        <label
                            htmlFor={id}
                            style={{
                                display: 'block',
                                marginBottom: 8,
                                fontWeight: 700,
                                textAlign: 'left',
                                color: isDark
                                    ? 'var(--cream-50)'
                                    : 'var(--ink-900)',
                            }}
                        >
                            Your email address
                        </label>
                        {errors.email && (
                            <p
                                id={`${id}-error`}
                                role="alert"
                                style={{
                                    margin: '0 0 8px',
                                    fontWeight: 700,
                                    textAlign: 'left',
                                    color: isDark ? '#ffc7bd' : '#9b1c12',
                                }}
                            >
                                <span className="sr-only">Error: </span>
                                {errors.email}
                            </p>
                        )}
                        <div
                            style={{
                                display: 'flex',
                                gap: 10,
                                flexWrap: 'wrap',
                            }}
                        >
                            <input
                                id={id}
                                name="email"
                                type="email"
                                autoComplete="email"
                                spellCheck={false}
                                aria-invalid={errors.email ? true : undefined}
                                aria-describedby={
                                    errors.email ? `${id}-error` : undefined
                                }
                                style={{
                                    flex: '1 1 220px',
                                    minHeight: 52,
                                    padding: '12px 18px',
                                    borderRadius: 999,
                                    border: isDark
                                        ? '2px solid var(--cream-300)'
                                        : '2px solid var(--ink-500)',
                                    background: isDark
                                        ? 'rgba(0,0,0,.25)'
                                        : 'white',
                                    color: isDark
                                        ? 'var(--cream-50)'
                                        : 'var(--ink-900)',
                                    fontFamily: 'var(--font-body)',
                                    fontSize: '1.125rem',
                                }}
                            />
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
                                style={
                                    isDark
                                        ? { boxShadow: 'var(--glow-marquee)' }
                                        : undefined
                                }
                            >
                                <Mail size={18} aria-hidden="true" />
                                {processing ? 'Signing you up…' : 'Sign me up'}
                            </button>
                        </div>
                    </div>
                )
            }
        </Form>
    );
}
