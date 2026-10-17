import type { Screening } from '../screening';

/**
 * New Year's screening of The General with live piano.
 * Values in [square brackets] are placeholders to replace before posting.
 */
export const event = {
    title: 'The General',
    director: 'Buster Keaton & Clyde Bruckman',
    year: 1926,
    certificate: 'U',
    cast: ['Buster Keaton'],
    accompaniment: 'Neil Brand',
    dateLong: 'Thursday 7 January',
    dateShort: { day: 'Thu', num: '7', mon: 'Jan' },
    doorsTime: '7:00pm',
    filmTime: '7:30pm',
    venue: "St John's Church",
    address: '[Address], Epping',
    price: '£10',
    priceNote: 'No booking fee',
    eventbriteUrl: '[Eventbrite URL]',
} as const satisfies Screening;

/** Path under public/ of the piano accompaniment for the promo, or null to render without it. */
export const pianoTrack: string | null = 'the-general/audio/piano.mp3';

/** Where the piano piece's final "button" chord sits in the source file, in seconds. */
export const pianoButtonAt = 49.6;
