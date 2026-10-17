import { Link } from '@inertiajs/react';
import PublicLayout from '@/components/public-layout';
import Seo from '@/components/seo';
import { venues } from '@/content/visit';
import { faq } from '@/routes';

function Detail({ label, value }: { label: string; value: string | null }) {
    if (!value) {
        return null;
    }

    return (
        <div style={{ marginTop: 16 }}>
            <dt style={{ fontFamily: 'var(--font-ui)', fontWeight: 700 }}>
                {label}
            </dt>
            <dd
                style={{
                    margin: '4px 0 0',
                    whiteSpace: 'pre-line',
                    color: 'var(--ink-700)',
                }}
            >
                {value}
            </dd>
        </div>
    );
}

export default function Visit() {
    return (
        <PublicLayout>
            <Seo
                title="Visiting us"
                description="Where Epping at the Movies screens films in Epping, and how to get there."
            />
            <h1
                style={{
                    fontFamily: 'var(--font-display)',
                    fontWeight: 700,
                    fontSize: 'clamp(2.2rem, 5vw, 3.4rem)',
                    margin: '0 0 12px',
                }}
            >
                Visiting us
            </h1>
            <p
                style={{
                    fontSize: '1.125rem',
                    color: 'var(--ink-700)',
                    margin: '0 0 40px',
                    maxWidth: '62ch',
                }}
            >
                Doors open half an hour before the film starts. Each film's page
                says where it's showing.{' '}
                <Link href={faq()} style={{ color: 'var(--plum-600)' }}>
                    Questions about your visit?
                </Link>
            </p>
            {venues.map((venue) => (
                <section
                    key={venue.id}
                    id={venue.id}
                    style={{ marginBottom: 48, maxWidth: '62ch' }}
                >
                    <h2
                        style={{
                            fontFamily: 'var(--font-display)',
                            fontWeight: 700,
                            fontSize: 'clamp(1.5rem, 3vw, 2rem)',
                            margin: '0 0 8px',
                        }}
                    >
                        {venue.name}
                    </h2>
                    <p style={{ fontSize: '1.125rem', margin: 0 }}>
                        {venue.when}
                    </p>
                    <dl style={{ margin: 0, fontSize: '1.125rem' }}>
                        <Detail label="Address" value={venue.address} />
                        <Detail
                            label="Getting here"
                            value={venue.gettingHere}
                        />
                        <Detail label="Parking" value={venue.parking} />
                        <Detail label="Access" value={venue.access} />
                    </dl>
                </section>
            ))}
        </PublicLayout>
    );
}
