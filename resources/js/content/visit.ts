/**
 * Where we screen, for the visit page. A detail that is null is not shown, so a venue can be
 * listed before every detail is confirmed.
 */
export type Venue = {
    /** The anchor for linking to this venue's section, e.g. /visit#town-hall. */
    id: string;
    name: string;
    when: string;
    address: string | null;
    gettingHere: string | null;
    parking: string | null;
    access: string | null;
};

export const venues: Venue[] = [
    {
        id: 'town-hall',
        name: 'Epping Town Hall',
        when: 'Most of our screenings are at the Town Hall.',
        address: null,
        gettingHere: null,
        parking: null,
        access: null,
    },
    {
        id: 'church',
        name: 'The church across the street',
        when: 'Our first screening of each year is at the church across the street from the Town Hall.',
        address: null,
        gettingHere: null,
        parking: null,
        access: null,
    },
];
