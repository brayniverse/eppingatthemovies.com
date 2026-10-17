/**
 * Copy for the sponsor page.
 */
export const sponsor: {
    intro: string;
    why: string;
    ways: { title: string; description: string }[];
} = {
    intro: 'Epping at the Movies is run entirely by volunteers, and every screening is made possible by local businesses, organisations and people who believe Epping deserves its own cinema.',
    why: 'Sponsorship helps us pay for film licences, equipment and the hall, and keeps our tickets affordable. In return, we thank our sponsors on our website and to the audiences who come along.',
    ways: [
        {
            title: 'Sponsor a screening',
            description:
                'Put your name to a single night, and we will thank you to the audience on the evening.',
        },
        {
            title: 'Sponsor a season',
            description:
                'Support a run of screenings and be thanked at every one of them, with your logo on our website.',
        },
        {
            title: 'Help in kind',
            description:
                'Printing, refreshments, prizes for raffles or professional services all make a real difference, and we thank in-kind supporters too.',
        },
    ],
};
