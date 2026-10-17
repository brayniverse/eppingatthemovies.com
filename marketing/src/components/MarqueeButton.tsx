import { colors, fonts } from '../brand';
import { Icon } from './Icon';

/**
 * The landing page's `.eatm-btn-marquee` pill, with an adjustable glow strength.
 */
export const MarqueeButton: React.FC<{ label: string; scale?: number; glow?: number }> = ({ label, scale = 1, glow = 1 }) => {
    return (
        <div
            style={{
                display: 'inline-flex',
                alignItems: 'center',
                gap: 18 * scale,
                padding: `${26 * scale}px ${52 * scale}px`,
                borderRadius: 999,
                background: colors.marquee500,
                color: colors.plum900,
                fontFamily: fonts.body,
                fontWeight: 700,
                fontSize: 44 * scale,
                letterSpacing: '0.01em',
                whiteSpace: 'nowrap',
                boxShadow: `0 0 0 ${8 * scale}px rgba(244, 184, 82, ${0.22 * glow}), 0 0 ${48 * scale}px rgba(244, 184, 82, ${0.45 * glow})`,
            }}
        >
            <Icon name="ticket" size={44 * scale} color={colors.plum900} />
            {label}
        </div>
    );
};
