import { Form, Head, Link, router, usePage } from '@inertiajs/react';
import { CalendarDays, MapPin, Ticket } from 'lucide-react';
import PublicLayout from '@/components/public-layout';
import { logout, whatsOn } from '@/routes';
import { edit } from '@/routes/profile';
import { send } from '@/routes/verification';
import type { AdminSection } from '@/types/admin';

type Booking = {
    id: number;
    order_number: string;
    title: string;
    starts_at: string | null;
    venue: string | null;
    status: 'confirmed' | 'refunded' | 'cancelled';
    status_label: string;
    ticket_quantity: number;
    tickets: { name: string; quantity: number }[];
    eventbrite_url: string | null;
};

type Props = {
    emailVerified: boolean;
    upcomingBookings: Booking[];
    pastBookings: Booking[];
};

const sectionHeadingStyle = {
    fontFamily: 'var(--font-display)',
    fontWeight: 700,
    fontSize: 'clamp(1.5rem, 3vw, 2rem)',
    margin: '48px 0 8px',
} as const;

const factStyle = {
    display: 'flex',
    alignItems: 'flex-start',
    gap: 10,
    margin: 0,
} as const;

function BookingCard({ booking }: { booking: Booking }) {
    const tickets = booking.tickets
        .map((ticket) => `${ticket.quantity} × ${ticket.name}`)
        .join(', ');

    return (
        <article
            style={{
                display: 'grid',
                gap: 10,
                padding: 24,
                borderRadius: 'var(--r-md)',
                border: '2px solid var(--cream-300)',
                background: 'var(--eatm-surface)',
            }}
        >
            <h3
                style={{
                    fontFamily: 'var(--font-display)',
                    fontSize: '1.375rem',
                    margin: 0,
                }}
            >
                {booking.title}
            </h3>
            {booking.status !== 'confirmed' && (
                <p style={{ margin: 0, fontWeight: 700 }}>
                    {booking.status_label}
                </p>
            )}
            {booking.starts_at && (
                <p style={factStyle}>
                    <CalendarDays
                        size={22}
                        aria-hidden="true"
                        color="var(--plum-600)"
                    />
                    {booking.starts_at}
                </p>
            )}
            {booking.venue && (
                <p style={factStyle}>
                    <MapPin
                        size={22}
                        aria-hidden="true"
                        color="var(--plum-600)"
                    />
                    {booking.venue}
                </p>
            )}
            {booking.status === 'confirmed' && (
                <p style={factStyle}>
                    <Ticket
                        size={22}
                        aria-hidden="true"
                        color="var(--plum-600)"
                    />
                    {tickets}
                </p>
            )}
            <p style={{ margin: 0, color: 'var(--ink-700)' }}>
                Order number {booking.order_number}
            </p>
            {booking.eventbrite_url && (
                <a href={booking.eventbrite_url} style={{ fontWeight: 600 }}>
                    View this booking on Eventbrite
                </a>
            )}
        </article>
    );
}

function BookingList({ bookings }: { bookings: Booking[] }) {
    return (
        <div
            style={{
                display: 'grid',
                gridTemplateColumns: 'repeat(auto-fit, minmax(300px, 1fr))',
                gap: 16,
            }}
        >
            {bookings.map((booking) => (
                <BookingCard key={booking.id} booking={booking} />
            ))}
        </div>
    );
}

export default function Dashboard({
    emailVerified,
    upcomingBookings,
    pastBookings,
}: Props) {
    const { adminSections } = usePage<{ adminSections: AdminSection[] }>()
        .props;

    return (
        <PublicLayout>
            <Head title="My bookings" />
            <div style={{ maxWidth: 960 }}>
                <h1
                    style={{
                        fontFamily: 'var(--font-display)',
                        fontWeight: 700,
                        fontSize: 'clamp(2.2rem, 5vw, 3.4rem)',
                        margin: '0 0 16px',
                    }}
                >
                    My bookings
                </h1>

                {!emailVerified ? (
                    <>
                        <h2 style={sectionHeadingStyle}>
                            Please confirm your email address
                        </h2>
                        <p style={{ maxWidth: '62ch' }}>
                            We show your bookings once you have confirmed your
                            email address. Open the link we emailed you, or ask
                            for a new one.
                        </p>
                        <Form {...send.form()}>
                            {({ processing, wasSuccessful }) =>
                                wasSuccessful ? (
                                    <p
                                        role="status"
                                        style={{ fontWeight: 700 }}
                                    >
                                        We've sent you a new link. Please check
                                        your email.
                                    </p>
                                ) : (
                                    <button
                                        type="submit"
                                        className="eatm-btn eatm-btn-primary"
                                        disabled={processing}
                                    >
                                        {processing
                                            ? 'Sending…'
                                            : 'Email me a new link'}
                                    </button>
                                )
                            }
                        </Form>
                    </>
                ) : (
                    <>
                        <p style={{ maxWidth: '62ch' }}>
                            Your tickets are in the confirmation email from
                            Eventbrite.
                        </p>

                        <h2 style={sectionHeadingStyle}>Upcoming bookings</h2>
                        {upcomingBookings.length === 0 ? (
                            <p>
                                You have no upcoming bookings.{' '}
                                <Link href={whatsOn()}>See what's on</Link>
                            </p>
                        ) : (
                            <BookingList bookings={upcomingBookings} />
                        )}

                        {pastBookings.length > 0 && (
                            <>
                                <h2 style={sectionHeadingStyle}>
                                    Past bookings
                                </h2>
                                <BookingList bookings={pastBookings} />
                            </>
                        )}
                    </>
                )}

                {adminSections.length > 0 && (
                    <>
                        <h2 style={sectionHeadingStyle}>Volunteer tools</h2>
                        <ul
                            style={{
                                margin: 0,
                                paddingLeft: 24,
                                display: 'grid',
                                gap: 4,
                            }}
                        >
                            {adminSections.map((section) => (
                                <li key={section.key}>
                                    <Link
                                        href={section.href}
                                        style={{
                                            display: 'inline-flex',
                                            alignItems: 'center',
                                            minHeight: 44,
                                        }}
                                    >
                                        {section.title}
                                    </Link>
                                </li>
                            ))}
                        </ul>
                    </>
                )}

                <h2 style={sectionHeadingStyle}>Your account</h2>
                <div
                    style={{
                        display: 'flex',
                        flexWrap: 'wrap',
                        gap: 12,
                        marginTop: 16,
                    }}
                >
                    <Link href={edit()} className="eatm-btn eatm-btn-ghost">
                        Account settings
                    </Link>
                    <Link
                        href={logout()}
                        as="button"
                        onClick={() => router.flushAll()}
                        className="eatm-btn eatm-btn-ghost"
                        data-test="logout-button"
                    >
                        Sign out
                    </Link>
                </div>
            </div>
        </PublicLayout>
    );
}
