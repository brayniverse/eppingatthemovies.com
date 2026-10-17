import { colors } from '../brand';

/**
 * A row of marquee bulbs. `lit` is how many bulbs (from the left) are switched on,
 * and `chase` flips which alternate bulbs are dimmed.
 */
export const BulbRow: React.FC<{ count: number; size?: number; gap?: number; lit?: number; chase?: boolean }> = ({
    count,
    size = 22,
    gap = 28,
    lit = count,
    chase = false,
}) => {
    return (
        <div style={{ display: 'flex', gap, alignItems: 'center', justifyContent: 'center' }}>
            {Array.from({ length: count }).map((_, i) => {
                const brightness = Math.max(0, Math.min(1, lit - i));
                const isDim = (i % 2 === 1) !== chase;

                return (
                    <span
                        key={i}
                        style={{
                            width: size,
                            height: size,
                            borderRadius: '50%',
                            background: brightness === 0 ? 'rgba(244, 184, 82, 0.15)' : isDim ? colors.marquee600 : colors.marquee500,
                            opacity: 0.25 + brightness * 0.75,
                            boxShadow:
                                brightness === 0
                                    ? 'none'
                                    : isDim
                                      ? `0 0 ${size * 0.5}px rgba(232, 162, 58, ${0.5 * brightness})`
                                      : `0 0 ${size * 0.8}px rgba(244, 184, 82, ${0.85 * brightness}), 0 0 ${size * 1.8}px rgba(244, 184, 82, ${0.45 * brightness})`,
                        }}
                    />
                );
            })}
        </div>
    );
};
