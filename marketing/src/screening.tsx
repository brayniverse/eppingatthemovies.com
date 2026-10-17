import { createContext, useContext } from 'react';
import type { CalculateMetadataFunction } from 'remotion';

/**
 * A screening as the site's marketing API returns it. Drafts may be missing any detail.
 */
type ApiScreening = {
    id: number;
    slug: string | null;
    status: 'draft' | 'in_review' | 'approved' | 'cancelled';
    title: string | null;
    director: string | null;
    year: number | null;
    runtime: number | null;
    certificate: string | null;
    synopsis: string | null;
    cast: string[];
    /** Live music or other accompaniment, e.g. a pianist for a silent film. */
    accompaniment: string | null;
    dateLong: string | null;
    dateShort: { day: string; num: string; mon: string } | null;
    doorsTime: string | null;
    filmTime: string | null;
    venue: string | null;
    address: string | null;
    /** "£7", or "£7 · £5 child" when there are child tickets. */
    price: string | null;
    priceNote: string;
    posterUrl: string | null;
    backdropUrl: string | null;
    eventbriteUrl: string | null;
    /** The public film page, once the screening has been announced. */
    filmUrl: string | null;
};

/**
 * The details every promo needs about a screening: the API's, with the ones a promo can't
 * do without guaranteed to be there.
 */
export type Screening = ApiScreening & {
    title: string;
    dateLong: string;
    dateShort: { day: string; num: string; mon: string };
    doorsTime: string;
    filmTime: string;
    venue: string;
};

/**
 * Props every screening composition takes. `screening` is the ID or slug to fetch, or empty
 * for the next upcoming screening; `data` is filled in by `loadScreening` before rendering.
 */
export type ScreeningProps = {
    screening: string;
    data?: Screening;
};

export const siteUrl = 'https://eppingatthemovies.com';

/**
 * Request a path of the site's marketing API, using the site and token from marketing/.env.
 */
const api = async <T,>(path: string, signal?: AbortSignal): Promise<T> => {
    const base = process.env.EATM_SITE_URL;
    const token = process.env.EATM_MARKETING_TOKEN;

    if (!base || !token) {
        throw new Error('Set EATM_SITE_URL and EATM_MARKETING_TOKEN in marketing/.env.');
    }

    const response = await fetch(`${base.replace(/\/$/, '')}/api/marketing/${path}`, {
        headers: { Accept: 'application/json', Authorization: `Bearer ${token}` },
        signal,
    });

    if (!response.ok) {
        throw new Error(`The site answered ${response.status} for /api/marketing/${path}.`);
    }

    return ((await response.json()) as { data: T }).data;
};

/**
 * Check a screening has what every promo needs, saying what to add on the site if not.
 */
const complete = (screening: ApiScreening): Screening => {
    const missing = [
        screening.title === null && 'a title',
        screening.dateLong === null && 'a date and time',
        screening.venue === null && 'a venue',
    ].filter(Boolean);

    if (missing.length > 0) {
        throw new Error(`Screening ${screening.slug ?? screening.id} needs ${missing.join(', ')} before it can be promoted.`);
    }

    return screening as Screening;
};

export const fetchUpcomingScreenings = (signal?: AbortSignal): Promise<ApiScreening[]> => api('screenings', signal);

/**
 * Fetch a screening by ID or slug, or the next upcoming screening when no key is given.
 */
export const fetchScreening = async (key: string, signal?: AbortSignal): Promise<Screening> => {
    if (key.trim() === '') {
        const [next] = await fetchUpcomingScreenings(signal);

        if (!next) {
            throw new Error('There are no upcoming screenings. Set the screening prop to an ID or slug.');
        }

        return complete(next);
    }

    return complete(await api<ApiScreening>(`screenings/${encodeURIComponent(key)}`, signal));
};

/**
 * Fetch the screening named by the `screening` prop before the composition renders.
 */
export const loadScreening = async <P extends ScreeningProps>({
    props,
    abortSignal,
}: Parameters<CalculateMetadataFunction<P>>[0]): Promise<{ props: P }> => ({
    props: { ...props, data: await fetchScreening(props.screening, abortSignal) },
});

const ScreeningContext = createContext<Screening | null>(null);

export const ScreeningProvider = ScreeningContext.Provider;

/**
 * The screening the current composition promotes.
 */
export const useScreening = (): Screening => {
    const screening = useContext(ScreeningContext);

    if (screening === null) {
        throw new Error('useScreening() needs a composition wrapped in withScreening().');
    }

    return screening;
};

/**
 * Wrap a composition so the screening loaded into its props is available to `useScreening()`.
 */
export const withScreening = <P extends object>(Component: React.FC<P>): React.FC<P & ScreeningProps> => {
    const WithScreening: React.FC<P & ScreeningProps> = ({ screening: _key, data, ...props }) => {
        if (!data) {
            throw new Error('The screening has not been loaded. Register the composition with calculateMetadata={loadScreening}.');
        }

        return (
            <ScreeningProvider value={data}>
                <Component {...(props as P)} />
            </ScreeningProvider>
        );
    };

    return WithScreening;
};

/**
 * The film's credits on one line, leaving out whatever is unknown: "Steven Soderbergh · 2025 · cert 15".
 */
export const credits = (screening: Screening): string =>
    [screening.director, screening.year, screening.certificate && `cert ${screening.certificate}`].filter(Boolean).join(' · ');

/**
 * Ask TMDB for a sharper poster than the 500px one the site stores, since promos draw it at up to 600px.
 */
export const largePoster = (url: string): string => url.replace('/t/p/w500/', '/t/p/w780/');

/**
 * The two leads promos credit, "Ian McKellen & Michaela Coel", or null when the cast is unknown.
 */
export const starring = (screening: Screening): string | null => screening.cast.slice(0, 2).join(' & ') || null;

/**
 * The booking button's label: Eventbrite once the event exists, otherwise the website.
 */
export const bookingLabel = (screening: Screening): string => (screening.eventbriteUrl ? 'Book on Eventbrite' : 'eppingatthemovies.com');

/** The display serif's average glyph width, in ems, with a little room for wide letters. */
const glyphWidth = 0.6;

/**
 * A title's font size, shrunk from `max` so the title fits within `lines` lines of `width` pixels
 * and its longest word fits on one, but never below `min`. Lines are counted as 80% full, since
 * words wrap before the edge.
 */
export const titleSize = (title: string, { max, width, lines, min }: { max: number; width: number; lines: number; min: number }): number => {
    const longestWord = Math.max(...title.split(/\s+/).map((word) => word.length));
    const fitsLines = (width * lines * 0.8) / (title.length * glyphWidth);
    const fitsWord = width / (longestWord * glyphWidth);

    return Math.max(min, Math.min(max, fitsLines, fitsWord));
};
