import { Img, staticFile } from 'remotion';
import { colors, fonts } from '../brand';

/**
 * The "Epping at the Movies" lockup with the tree logo, sized for dark backgrounds.
 */
export const Wordmark: React.FC<{ size?: number }> = ({ size = 56 }) => {
    return (
        <div style={{ display: 'flex', alignItems: 'center', gap: size * 0.4 }}>
            <Img src={staticFile('images/tree-cream.svg')} style={{ height: size * 1.9, display: 'block' }} />
            <span
                style={{
                    fontFamily: fonts.display,
                    fontWeight: 700,
                    fontSize: size,
                    color: colors.cream50,
                    whiteSpace: 'nowrap',
                    lineHeight: 1.05,
                }}
            >
                Epping <span style={{ fontStyle: 'italic', fontWeight: 400, color: colors.marquee400 }}>at the</span> Movies
            </span>
        </div>
    );
};
