import { Form, Head, Link } from '@inertiajs/react';
import { CalendarDays, ExternalLink, MapPin, Ticket } from 'lucide-react';
import Heading from '@/components/heading';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Spinner } from '@/components/ui/spinner';
import { dashboard, home } from '@/routes';
import { send } from '@/routes/verification';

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

function BookingCard({ booking }: { booking: Booking }) {
    const tickets = booking.tickets
        .map((ticket) => `${ticket.quantity} × ${ticket.name}`)
        .join(', ');

    return (
        <Card>
            <CardHeader className="flex flex-row items-start justify-between gap-4">
                <CardTitle className="text-lg">{booking.title}</CardTitle>
                {booking.status !== 'confirmed' && (
                    <Badge variant="secondary">{booking.status_label}</Badge>
                )}
            </CardHeader>
            <CardContent className="space-y-2 text-base">
                {booking.starts_at && (
                    <p className="flex items-center gap-2">
                        <CalendarDays className="size-4 shrink-0 text-muted-foreground" />
                        {booking.starts_at}
                    </p>
                )}
                {booking.venue && (
                    <p className="flex items-center gap-2">
                        <MapPin className="size-4 shrink-0 text-muted-foreground" />
                        {booking.venue}
                    </p>
                )}
                {booking.status === 'confirmed' && (
                    <p className="flex items-center gap-2">
                        <Ticket className="size-4 shrink-0 text-muted-foreground" />
                        {tickets}
                    </p>
                )}
                <p className="text-sm text-muted-foreground">
                    Order number {booking.order_number}
                </p>
                {booking.eventbrite_url && (
                    <Button variant="outline" asChild className="mt-2">
                        <a
                            href={booking.eventbrite_url}
                            target="_blank"
                            rel="noreferrer"
                        >
                            View on Eventbrite
                            <ExternalLink />
                        </a>
                    </Button>
                )}
            </CardContent>
        </Card>
    );
}

export default function Dashboard({
    emailVerified,
    upcomingBookings,
    pastBookings,
}: Props) {
    return (
        <>
            <Head title="My bookings" />
            <div className="flex h-full flex-1 flex-col gap-8 p-4">
                {!emailVerified ? (
                    <div className="space-y-4">
                        <Heading
                            title="Verify your email address"
                            description="We show your bookings once you have confirmed your email address. Open the link we emailed you, or ask for a new one."
                        />
                        <Form {...send.form()}>
                            {({ processing, wasSuccessful }) => (
                                <div className="flex items-center gap-4">
                                    <Button disabled={processing}>
                                        {processing && <Spinner />}
                                        Email me a new link
                                    </Button>
                                    {wasSuccessful && (
                                        <p className="text-sm text-green-600">
                                            Sent. Check your email.
                                        </p>
                                    )}
                                </div>
                            )}
                        </Form>
                    </div>
                ) : (
                    <>
                        <section className="space-y-4">
                            <Heading
                                title="Upcoming bookings"
                                description="Your tickets are in the confirmation email from Eventbrite."
                            />
                            {upcomingBookings.length === 0 ? (
                                <p className="text-muted-foreground">
                                    You have no upcoming bookings.{' '}
                                    <Link
                                        href={home()}
                                        className="text-foreground underline underline-offset-4"
                                    >
                                        See what's on
                                    </Link>
                                </p>
                            ) : (
                                <div className="grid gap-4 md:grid-cols-2">
                                    {upcomingBookings.map((booking) => (
                                        <BookingCard
                                            key={booking.id}
                                            booking={booking}
                                        />
                                    ))}
                                </div>
                            )}
                        </section>

                        {pastBookings.length > 0 && (
                            <section className="space-y-4">
                                <Heading title="Past bookings" />
                                <div className="grid gap-4 md:grid-cols-2">
                                    {pastBookings.map((booking) => (
                                        <BookingCard
                                            key={booking.id}
                                            booking={booking}
                                        />
                                    ))}
                                </div>
                            </section>
                        )}
                    </>
                )}
            </div>
        </>
    );
}

Dashboard.layout = {
    breadcrumbs: [
        {
            title: 'My bookings',
            href: dashboard(),
        },
    ],
};
