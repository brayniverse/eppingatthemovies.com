export interface Sponsor {
    name: string;
    role: string | null;
    logoUrl: string | null;
    websiteUrl: string | null;
}

/**
 * A sponsor's logo, or name when there is no logo, linking to their website when they have one.
 */
export default function SponsorCard({ sponsor }: { sponsor: Sponsor }) {
    const card = (
        <div
            style={{
                padding: '28px 24px',
                background: 'var(--eatm-surface)',
                border: '1px solid var(--eatm-border)',
                borderRadius: 'var(--r-md)',
                boxShadow: 'var(--shadow-xs)',
                display: 'grid',
                placeItems: 'center',
                minHeight: 120,
                textAlign: 'center',
            }}
        >
            {sponsor.logoUrl ? (
                <img
                    src={sponsor.logoUrl}
                    alt={sponsor.name}
                    style={{
                        maxHeight: 64,
                        maxWidth: '100%',
                        objectFit: 'contain',
                    }}
                />
            ) : (
                <div
                    style={{
                        fontFamily: 'var(--font-display)',
                        fontWeight: 700,
                        fontSize: 22,
                        color: 'var(--plum-700)',
                        lineHeight: 1.15,
                    }}
                >
                    {sponsor.name}
                </div>
            )}
            {sponsor.role && (
                <div
                    style={{
                        fontFamily: 'var(--font-ui)',
                        fontSize: 12,
                        fontWeight: 600,
                        letterSpacing: '0.16em',
                        textTransform: 'uppercase',
                        color: 'var(--ink-500)',
                        marginTop: 8,
                    }}
                >
                    {sponsor.role}
                </div>
            )}
        </div>
    );

    return sponsor.websiteUrl ? (
        <a
            href={sponsor.websiteUrl}
            target="_blank"
            rel="noopener noreferrer"
            style={{ textDecoration: 'none' }}
        >
            {card}
        </a>
    ) : (
        card
    );
}
