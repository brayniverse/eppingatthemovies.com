export type PollImage = { src: string; kind: 'poster' | 'still' };

export type Poll = {
    id: string;
    eyebrow: string;
    question: string;
    options: readonly string[];
    /** Vote counts per option, in option order, or null until the poll closes. */
    results: readonly number[] | null;
    image?: PollImage;
    /** The native Story sticker the background is designed for. */
    sticker: 'poll' | 'slider';
};

/**
 * Community polls. Each one renders a Story background, a "vote in the comments" feed post
 * and a results post. Add a poll here to get all three.
 */
export const polls: readonly Poll[] = [
    {
        id: 'what-next',
        eyebrow: 'You choose',
        question: 'What should we screen next?',
        options: ['A timeless classic', 'A recent release', 'A family favourite', 'A cult gem'],
        results: null,
        sticker: 'poll',
    },
    {
        id: 'best-night',
        eyebrow: 'Help us plan',
        question: 'Which night suits you best for a screening?',
        options: ['Thursday', 'Friday', 'Saturday', 'Sunday afternoon'],
        results: null,
        sticker: 'poll',
    },
    {
        id: 'rate-the-christophers',
        eyebrow: 'Your verdict',
        question: 'How would you rate The Christophers?',
        options: ['★★★★★', '★★★★', '★★★', '★★ or fewer'],
        results: null,
        image: { src: 'images/the-christophers-poster.jpg', kind: 'poster' },
        sticker: 'slider',
    },
    {
        id: 'silent-with-live-music',
        eyebrow: 'Community poll',
        question: 'Ever seen a silent film with live music?',
        options: ['Yes, and loved it', "Never, but I'm curious", "I'll be at The General!"],
        results: null,
        image: { src: 'the-general/stills/locomotive.jpg', kind: 'still' },
        sticker: 'poll',
    },
    {
        id: 'interval-treat',
        eyebrow: 'Just for fun',
        question: "What's your interval treat?",
        options: ['Popcorn', 'Ice cream', 'Something from the bar', 'Tea & biscuits'],
        results: null,
        sticker: 'poll',
    },
];

export const findPoll = (id: string): Poll => {
    const poll = polls.find((p) => p.id === id);

    if (!poll) {
        throw new Error(`Unknown poll "${id}"`);
    }

    return poll;
};
