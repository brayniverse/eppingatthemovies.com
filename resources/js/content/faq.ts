/**
 * Questions for the FAQ page. An entry whose answer is null is not shown, so questions can be
 * listed here before the answer is confirmed.
 */
export type FaqEntry = {
    question: string;
    answer: string | null;
};

export const faqs: FaqEntry[] = [
    {
        question: 'How do I get tickets?',
        answer: "Book online through Eventbrite from the film's page, or pay on the door. We take card payments only on the door.",
    },
    {
        question: 'What time do doors open?',
        answer: "Half an hour before the film starts. The time on each film's page is when the film begins.",
    },
    {
        question: 'Can I bring food and drink?',
        answer: null,
    },
    {
        question: 'Is the venue accessible?',
        answer: null,
    },
    {
        question: 'Can children come without an adult?',
        answer: null,
    },
    {
        question: 'Do you check age ratings?',
        answer: null,
    },
    {
        question: 'Can I get a refund?',
        answer: null,
    },
    {
        question: 'Where can I park?',
        answer: null,
    },
];
