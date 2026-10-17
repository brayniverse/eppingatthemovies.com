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
