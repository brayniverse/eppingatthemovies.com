import { staticFile } from 'remotion';
import type { Screening } from '../screening';

/**
 * The community screening the Christophers posts promote, as the site's marketing API described
 * it for the first post. They are one-off posts, so the details are written in rather than fetched.
 */
export const screening: Screening = {
    id: 0,
    slug: 'the-christophers',
    status: 'approved',
    title: 'The Christophers',
    director: 'Steven Soderbergh',
    year: 2025,
    runtime: null,
    certificate: null,
    synopsis: null,
    cast: ['Ian McKellen', 'Michaela Coel'],
    accompaniment: null,
    dateLong: 'Friday 6 November',
    dateShort: { day: 'Fri', num: '6', mon: 'Nov' },
    doorsTime: '7:00pm',
    filmTime: '7:30pm',
    venue: 'Epping Hall',
    address: "St John's Road, CM16 5JU",
    price: '£7',
    priceNote: 'No booking fee',
    posterUrl: staticFile('images/the-christophers-poster.jpg'),
    backdropUrl: null,
    eventbriteUrl: null,
    filmUrl: null,
};

/** The first post's booking button, which pointed at the screening's Eventbrite event. */
export const bookingLabel = 'Book on Eventbrite';
