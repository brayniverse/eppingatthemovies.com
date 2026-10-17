/**
 * Renders a screening's marketing pack to out/<slug>/: the Instagram Reel and post, the Facebook
 * Reel and feed video, the Eventbrite banner, and captions.md with text to post alongside them.
 *
 *   node scripts/render-screening.mjs <id|slug>   one screening, in any status
 *   node scripts/render-screening.mjs --upcoming  every upcoming screening that isn't cancelled
 *
 * Screening details come from the site's marketing API, using EATM_SITE_URL and
 * EATM_MARKETING_TOKEN from marketing/.env. A screening whose slug or ID is in src/bespoke.json
 * renders that set of compositions instead of the shared "Screening" set.
 */
import { execFileSync } from 'node:child_process';
import { mkdirSync, readFileSync, writeFileSync } from 'node:fs';

process.loadEnvFile('.env');

const formats = [
    { id: 'InstagramReel', command: 'render', file: 'instagram-reel.mp4', flags: ['--codec=h264'] },
    { id: 'InstagramPost', command: 'still', file: 'instagram-post.png', flags: [] },
    { id: 'FacebookReel', command: 'render', file: 'facebook-reel.mp4', flags: ['--codec=h264'] },
    { id: 'FacebookFeed', command: 'render', file: 'facebook-feed.mp4', flags: ['--codec=h264'] },
    { id: 'EventbriteBanner', command: 'still', file: 'eventbrite-banner.jpg', flags: ['--image-format=jpeg', '--jpeg-quality=92'] },
];

const bespoke = JSON.parse(readFileSync('src/bespoke.json', 'utf8'));
const remotion = (args) => execFileSync('npx', ['remotion', ...args], { stdio: 'inherit' });

const api = async (path) => {
    const { EATM_SITE_URL: base, EATM_MARKETING_TOKEN: token } = process.env;

    if (!base || !token) {
        throw new Error('Set EATM_SITE_URL and EATM_MARKETING_TOKEN in marketing/.env.');
    }

    const response = await fetch(`${base.replace(/\/$/, '')}/api/marketing/${path}`, {
        headers: { Accept: 'application/json', Authorization: `Bearer ${token}` },
    });

    if (!response.ok) {
        throw new Error(`The site answered ${response.status} for /api/marketing/${path}.`);
    }

    return (await response.json()).data;
};

const sentence = (text) => (/[.!?]$/.test(text) ? text : `${text}.`);

/**
 * Post text for each platform, built from a fixed template so the wording stays on-brand.
 */
const captions = (screening) => {
    const film = screening.year ? `${screening.title} (${screening.year})` : screening.title;
    const link = screening.eventbriteUrl ?? screening.filmUrl ?? 'https://eppingatthemovies.com/whats-on';
    const lines = (booking) =>
        [
            `${film} at ${screening.venue}, ${screening.dateLong}.`,
            screening.synopsis,
            screening.cast.length > 0 ? `Starring ${screening.cast.slice(0, 2).join(' and ')}.` : null,
            screening.accompaniment ? `With live accompaniment by ${screening.accompaniment}.` : null,
            [`Doors ${screening.doorsTime}, film ${screening.filmTime}.`, screening.price && `Tickets ${screening.price}.`, sentence(screening.priceNote)]
                .filter(Boolean)
                .join(' '),
            booking,
        ]
            .filter(Boolean)
            .join('\n\n');

    return [
        `# ${film}`,
        '## Instagram',
        lines('Book now, link in bio.\n\n#EppingAtTheMovies #Epping #CommunityCinema'),
        '## Facebook',
        lines(`Book now: ${link}`),
    ].join('\n\n') + '\n';
};

const render = (screening) => {
    if (!screening.title || !screening.dateLong || !screening.venue) {
        throw new Error(`Screening ${screening.slug ?? screening.id} needs a title, a date and time, and a venue before it can be promoted.`);
    }

    const prefix = bespoke[screening.slug] ?? bespoke[String(screening.id)] ?? 'Screening';
    const outDir = `out/${screening.slug ?? `screening-${screening.id}`}`;
    const props = JSON.stringify({ screening: String(screening.id) });

    mkdirSync(outDir, { recursive: true });
    writeFileSync(`${outDir}/captions.md`, captions(screening));

    for (const format of formats) {
        console.log(`Rendering ${outDir}/${format.file}`);
        remotion([format.command, 'build', `${prefix}-${format.id}`, `${outDir}/${format.file}`, `--props=${props}`, '--log=error', ...format.flags]);
    }
};

const [key] = process.argv.slice(2);

if (!key) {
    throw new Error('Pass a screening ID or slug, or --upcoming.');
}

const screenings = key === '--upcoming' ? await api('screenings') : [await api(`screenings/${encodeURIComponent(key)}`)];

remotion(['bundle', '--out-dir=build', '--log=error']);

for (const screening of screenings) {
    render(screening);
}
