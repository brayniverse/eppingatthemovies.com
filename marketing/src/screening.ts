/**
 * The details every promo needs about a screening.
 */
export interface Screening {
    title: string;
    director: string;
    year: number;
    certificate: string;
    cast: readonly string[];
    dateLong: string;
    dateShort: { day: string; num: string; mon: string };
    doorsTime: string;
    filmTime: string;
    venue: string;
    address: string;
    price: string;
    priceNote: string;
    posterImage?: string;
    /** Live music or other accompaniment, e.g. a pianist for a silent film. */
    accompaniment?: string;
    eventbriteUrl: string;
}

/**
 * Event details for the 6 November 2026 screening.
 */
export const screening = {
    title: 'The Christophers',
    director: 'Steven Soderbergh',
    year: 2025,
    certificate: '15',
    cast: ['Ian McKellen', 'Michaela Coel'],
    dateLong: 'Friday 6 November',
    dateShort: { day: 'Fri', num: '6', mon: 'Nov' },
    doorsTime: '7:00pm',
    filmTime: '7:30pm',
    venue: 'Epping Hall',
    address: "St John's Road, CM16 5JU",
    price: '£7',
    priceNote: 'No booking fee',
    posterImage: 'images/the-christophers-poster.jpg',
    eventbriteUrl: 'https://www.eventbrite.co.uk/e/the-christophers-15-tickets-1999165207953?aff=erelpanelorg',
} as const satisfies Screening;
