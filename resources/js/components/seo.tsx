import { Head, usePage } from '@inertiajs/react';
import type { ReactElement } from 'react';

type JsonLd = Record<string, unknown>;

type SeoProps = {
    /** The page's own title; the site name is appended by the app's title template. */
    title: string;
    description: string;
    /** An absolute or root-relative image URL. Falls back to the site-wide share image. */
    image?: string | null;
    type?: 'website' | 'article';
    jsonLd?: JsonLd | JsonLd[];
};

const DEFAULT_IMAGE = '/images/share.png';

/**
 * Keep only the query parameters that change a page's content, so tracking parameters don't
 * create duplicate URLs in search results.
 */
function canonicalPath(url: string): string {
    const [path, query = ''] = url.split('?');
    const page = new URLSearchParams(query).get('page');

    return page && page !== '1' ? `${path}?page=${page}` : path;
}

/**
 * Search and social sharing tags for a public page: title, description, canonical URL,
 * Open Graph and Twitter cards, and optional JSON-LD structured data.
 */
export default function Seo({
    title,
    description,
    image,
    type = 'website',
    jsonLd,
}: SeoProps) {
    const page = usePage();
    const { appUrl, name } = page.props;

    const absolute = (path: string) =>
        /^https?:\/\//.test(path) ? path : `${appUrl}${path}`;

    const canonical = absolute(canonicalPath(page.url));
    const imageUrl = absolute(image || DEFAULT_IMAGE);
    const fullTitle = `${title} | ${name}`;

    const tags: ReactElement[] = [
        <meta key="description" name="description" content={description} />,
        <link key="canonical" rel="canonical" href={canonical} />,
        <meta key="og:site_name" property="og:site_name" content={name} />,
        <meta key="og:type" property="og:type" content={type} />,
        <meta key="og:title" property="og:title" content={fullTitle} />,
        <meta
            key="og:description"
            property="og:description"
            content={description}
        />,
        <meta key="og:url" property="og:url" content={canonical} />,
        <meta key="og:image" property="og:image" content={imageUrl} />,
        <meta key="og:locale" property="og:locale" content="en_GB" />,
        <meta
            key="twitter:card"
            name="twitter:card"
            content="summary_large_image"
        />,
    ];

    if (jsonLd) {
        tags.push(
            <script
                key="json-ld"
                type="application/ld+json"
                dangerouslySetInnerHTML={{
                    __html: JSON.stringify(jsonLd).replace(/</g, '\\u003c'),
                }}
            />,
        );
    }

    return <Head title={title}>{tags}</Head>;
}
