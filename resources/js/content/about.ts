/**
 * Copy for the about page. A paragraph that is null is not shown, so it can be listed here before
 * it is written.
 */
export const about: {
    story: string;
    whoRunsIt: string | null;
    organisation: string | null;
} = {
    story: "We started Epping at the Movies because we love film and thought Epping deserved its own. Every screening since has been put on by volunteers — neighbours who'd rather be setting out chairs and pouring wine than doing almost anything else on a Friday evening.",
    /** Who runs it and since when. */
    whoRunsIt: null,
    /** Whether we're a charity or CIC, with the registration number if there is one. */
    organisation: null,
};
