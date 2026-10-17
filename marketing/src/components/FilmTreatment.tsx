import { AbsoluteFill, random, useCurrentFrame } from 'remotion';

/**
 * Old-film treatment over its children: projector flicker, gate weave, grain,
 * occasional scratches and a vignette. Everything is seeded by frame, so renders are stable.
 */
export const FilmTreatment: React.FC<{ children: React.ReactNode; grayscale?: boolean; strength?: number }> = ({
    children,
    grayscale = true,
    strength = 1,
}) => {
    const frame = useCurrentFrame();
    const flicker = 1 + (random(`flicker-${frame}`) - 0.5) * 0.09 * strength;
    const weave = (random(`weave-${frame}`) - 0.5) * 2.4 * strength;
    const hasScratch = random(`scratch-${frame}`) < 0.18 * strength;
    const scratchX = random(`scratch-x-${frame}`) * 100;

    return (
        <AbsoluteFill style={{ overflow: 'hidden', background: '#000' }}>
            <AbsoluteFill
                style={{
                    transform: `translateY(${weave}px)`,
                    filter: `${grayscale ? 'grayscale(1) contrast(1.1)' : ''} brightness(${flicker})`,
                }}
            >
                {children}
            </AbsoluteFill>

            <AbsoluteFill style={{ mixBlendMode: 'overlay', opacity: 0.32 * strength }}>
                <svg width="100%" height="100%">
                    <filter id={`grain-${frame}`}>
                        <feTurbulence type="fractalNoise" baseFrequency="0.9" numOctaves={2} seed={frame % 24} />
                        <feColorMatrix type="saturate" values="0" />
                    </filter>
                    <rect width="100%" height="100%" filter={`url(#grain-${frame})`} />
                </svg>
            </AbsoluteFill>

            {hasScratch && (
                <div
                    style={{
                        position: 'absolute',
                        top: 0,
                        bottom: 0,
                        left: `${scratchX}%`,
                        width: 1.5,
                        background: 'rgba(255, 255, 255, 0.35)',
                    }}
                />
            )}

            <AbsoluteFill style={{ background: 'radial-gradient(ellipse at center, rgba(0,0,0,0) 55%, rgba(0,0,0,0.55) 100%)' }} />
        </AbsoluteFill>
    );
};
