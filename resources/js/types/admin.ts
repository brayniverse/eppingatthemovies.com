export type AdminSection = {
    key: string;
    title: string;
    href: string;
};

export type Paginated<T> = {
    data: T[];
    current_page: number;
    last_page: number;
    total: number;
    prev_page_url: string | null;
    next_page_url: string | null;
};

export type RoleOption = {
    id: number;
    name: string;
    assignable: boolean;
};

export type PermissionOption = {
    value: string;
    label: string;
    grantable: boolean;
};

export type PublishingStatus = 'draft' | 'in_review' | 'approved' | 'cancelled';

export type ScreeningFormValues = {
    title: string | null;
    tmdb_id: number | null;
    imdb_id: string | null;
    starts_at: string | null;
    venue_id: number | null;
    adult_price: string | null;
    child_price: string | null;
    visible_after: string | null;
    director: string | null;
    year: number | null;
    runtime: number | null;
    certificate: string | null;
    synopsis: string | null;
    cast: string | null;
    poster_url: string | null;
    backdrop_url: string | null;
    eventbrite_url: string | null;
};

export type VenueOption = {
    id: number;
    name: string;
};

export type PostSummary = {
    slug: string;
    title: string;
    summary: string | null;
    cover_image_url: string | null;
    date: string;
};
