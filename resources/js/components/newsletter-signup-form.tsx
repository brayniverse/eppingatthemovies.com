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
                            fontSize: 17,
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
                        <div
                            style={{
                                display: 'flex',
                                gap: 10,
                                flexWrap: 'wrap',
                            }}
                        >
                            <label htmlFor={id} className="sr-only">
                                Email address
                            </label>
                            <input
                                id={id}
                                name="email"
                                type="email"
                                autoComplete="email"
                                required
                                placeholder="you@example.com"
                                style={{
                                    flex: '1 1 220px',
                                    minHeight: 52,
                                    padding: '12px 18px',
                                    borderRadius: 999,
                                    border: isDark
                                        ? '1.5px solid rgba(245,236,217,.3)'
                                        : '1.5px solid rgba(0,0,0,.2)',
                                    background: isDark
                                        ? 'rgba(0,0,0,.25)'
                                        : 'white',
                                    color: isDark
                                        ? 'var(--cream-50)'
                                        : 'var(--ink-900)',
                                    fontFamily: 'var(--font-body)',
                                    fontSize: 17,
                                    outline: 'none',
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
                                <Mail size={18} /> Sign me up
                            </button>
                        </div>
                        {errors.email && (
                            <p
                                role="alert"
                                style={{
                                    margin: '10px 0 0',
                                    color: isDark ? '#ffb4a8' : '#b42318',
                                }}
                            >
                                {errors.email}
                            </p>
                        )}
                    </div>
                )
            }
        </Form>
    );
}
