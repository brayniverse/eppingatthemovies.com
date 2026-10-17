import { colors } from '../brand';

/**
 * The gold-and-plum framed 4:3 "screen".
 */
export const ScreenFrame: React.FC<{ width: number; children: React.ReactNode }> = ({ width, children }) => {
    return (
        <div
            style={{
                position: 'relative',
                width,
                height: Math.round(width * 0.75),
                overflow: 'hidden',
                boxShadow: `0 0 0 3px ${colors.marquee500}, 0 0 0 12px ${colors.plum900}, 0 30px 60px rgba(0, 0, 0, 0.5), 0 0 80px rgba(244, 184, 82, 0.18)`,
            }}
        >
            {children}
        </div>
    );
};
