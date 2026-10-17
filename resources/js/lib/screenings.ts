import type { ScreeningData } from '@/types';

/**
 * Determine whether tickets can be booked online for the screening.
 */
export function canBook(
    film: ScreeningData | null,
): film is ScreeningData & { eventbriteUrl: string } {
    return (
        Boolean(film?.eventbriteUrl) &&
        !film?.cancelled &&
        film?.availability !== 'sold_out'
    );
}

/**
 * Labels for the ticket availability badges.
 */
export const availabilityLabels = {
    sold_out: 'Sold out',
    few_left: 'Last few tickets',
} as const;

/**
 * The line under the booking button explaining how else to get a ticket.
 */
export function bookingNote(film: ScreeningData): string {
    if (film.cancelled) {
        return 'This screening has been cancelled.';
    }

    if (film.availability === 'sold_out') {
        return 'Sold out — we sometimes have returns on the door.';
    }

    if (film.eventbriteUrl) {
        return 'Prefer not to book online? Pay on the door (card only), subject to availability.';
    }

    return 'Pay on the door — card only please.';
}
