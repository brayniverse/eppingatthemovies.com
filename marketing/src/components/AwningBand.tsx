import { colors } from '../brand';

/**
 * Plum and cream awning stripes, as in public/images/stripes-awning.svg.
 */
export const AwningBand: React.FC<{ height: number; stripeWidth?: number; offset?: number }> = ({
    height,
    stripeWidth = 60,
    offset = 0,
}) => {
    return (
        <div
            style={{
                height,
                width: '100%',
                backgroundImage: `repeating-linear-gradient(90deg, ${colors.plum600} 0 ${stripeWidth}px, ${colors.cream50} ${stripeWidth}px ${stripeWidth * 2}px)`,
                backgroundPositionX: offset,
                boxShadow: '0 6px 14px rgba(0, 0, 0, 0.25)',
            }}
        />
    );
};
