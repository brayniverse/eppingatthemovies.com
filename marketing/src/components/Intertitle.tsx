import { Img, staticFile } from 'remotion';
import { colors, fonts } from '../brand';

const ink = '#0e0b0a';
const paper = '#f3ead6';

/** An art-deco fan ornament for the card's corners, drawn for the top-left corner. */
const CornerOrnament: React.FC<{ size: number; rotate: number; style: React.CSSProperties }> = ({ size, rotate, style }) => {
    return (
        <svg
            width={size}
            height={size}
            viewBox="0 0 60 60"
            style={{ position: 'absolute', transform: `rotate(${rotate}deg)`, ...style }}
            fill="none"
            stroke={colors.marquee500}
            strokeWidth={1.6}
        >
            <path d="M4 56 V12 Q4 4 12 4 H56" />
            <path d="M12 56 V20 Q12 12 20 12 H56" opacity={0.6} />
            <path d="M4 4 L22 22" />
            <circle cx={24} cy={24} r={2.6} fill={colors.marquee500} />
            <path d="M4 30 Q16 16 30 4" opacity={0.6} />
        </svg>
    );
};

/**
 * A 1920s-style intertitle card: black ground, double rule and gold deco corners.
 */
export const Intertitle: React.FC<{
    width: number;
    height: number;
    eyebrow?: React.ReactNode;
    headline: React.ReactNode;
    sub?: React.ReactNode;
    /** Display the headline in spaced capitals rather than italics. */
    caps?: boolean;
    showTree?: boolean;
}> = ({ width, height, eyebrow, headline, sub, caps = false, showTree = false }) => {
    const unit = width / 1000;
    const ornament = 64 * unit;
    const inset = 26 * unit;

    return (
        <div
            style={{
                position: 'relative',
                width,
                height,
                background: `radial-gradient(ellipse at center, #1a1513 0%, ${ink} 75%)`,
                color: paper,
                fontFamily: fonts.display,
                display: 'flex',
                flexDirection: 'column',
                alignItems: 'center',
                justifyContent: 'center',
                textAlign: 'center',
                padding: `${90 * unit}px ${110 * unit}px`,
                boxSizing: 'border-box',
            }}
        >
            <div style={{ position: 'absolute', inset, border: `${2 * unit}px solid ${paper}`, opacity: 0.75 }} />
            <div style={{ position: 'absolute', inset: inset + 10 * unit, border: `${1 * unit}px solid ${paper}`, opacity: 0.45 }} />
            <CornerOrnament size={ornament} rotate={0} style={{ top: inset + 18 * unit, left: inset + 18 * unit }} />
            <CornerOrnament size={ornament} rotate={90} style={{ top: inset + 18 * unit, right: inset + 18 * unit }} />
            <CornerOrnament size={ornament} rotate={180} style={{ bottom: inset + 18 * unit, right: inset + 18 * unit }} />
            <CornerOrnament size={ornament} rotate={270} style={{ bottom: inset + 18 * unit, left: inset + 18 * unit }} />

            {showTree && (
                <Img src={staticFile('images/tree-cream.svg')} style={{ height: 120 * unit, marginBottom: 22 * unit }} />
            )}
            {eyebrow && (
                <div style={{ fontStyle: 'italic', fontSize: 40 * unit, lineHeight: 1.3, opacity: 0.9 }}>{eyebrow}</div>
            )}
            <div
                style={{
                    fontWeight: 700,
                    fontStyle: caps ? 'normal' : 'italic',
                    fontSize: (caps ? 104 : 84) * unit,
                    letterSpacing: caps ? '0.12em' : '-0.01em',
                    textTransform: caps ? 'uppercase' : 'none',
                    lineHeight: 1.08,
                    margin: `${18 * unit}px 0`,
                    color: caps ? paper : colors.marquee400,
                }}
            >
                {headline}
            </div>
            {sub && <div style={{ fontSize: 38 * unit, lineHeight: 1.35, opacity: 0.9 }}>{sub}</div>}
        </div>
    );
};
