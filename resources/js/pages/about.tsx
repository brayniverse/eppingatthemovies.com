import { Link } from '@inertiajs/react';
import PublicLayout from '@/components/public-layout';
import Seo from '@/components/seo';
import { about } from '@/content/about';
import { whatsOn } from '@/routes';
import { create as sponsorCreate } from '@/routes/sponsor';
import { create as volunteerCreate } from '@/routes/volunteer';

const paragraphStyle = {
    fontSize: '1.1875rem',
    lineHeight: 1.6,
    color: 'var(--ink-700)',
    maxWidth: '62ch',
};

export default function About() {
    return (
        <PublicLayout>
            <Seo
                title="About us"
                description="Epping at the Movies is a volunteer-run community cinema at Epping Town Hall. Find out who we are and how it started."
            />
            <h1
                style={{
                    fontFamily: 'var(--font-display)',
                    fontWeight: 700,
                    fontSize: 'clamp(2.2rem, 5vw, 3.4rem)',
                    margin: '0 0 24px',
                }}
            >
                About Epping at the Movies
            </h1>
            <p style={paragraphStyle}>{about.story}</p>
            {about.whoRunsIt && <p style={paragraphStyle}>{about.whoRunsIt}</p>}
            {about.organisation && (
                <p style={paragraphStyle}>{about.organisation}</p>
            )}
            <p style={{ display: 'flex', flexWrap: 'wrap', gap: 24 }}>
                <Link
                    href={whatsOn()}
                    style={{
                        color: 'var(--plum-600)',
                        fontWeight: 600,
                        textDecoration: 'underline',
                    }}
                >
                    See what's on →
                </Link>
                <Link
                    href={volunteerCreate()}
                    style={{
                        color: 'var(--plum-600)',
                        fontWeight: 600,
                        textDecoration: 'underline',
                    }}
                >
                    Volunteer with us →
                </Link>
                <Link
                    href={sponsorCreate()}
                    style={{
                        color: 'var(--plum-600)',
                        fontWeight: 600,
                        textDecoration: 'underline',
                    }}
                >
                    Become a sponsor →
                </Link>
            </p>
        </PublicLayout>
    );
}
