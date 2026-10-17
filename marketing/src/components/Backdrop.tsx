import { AbsoluteFill, staticFile } from 'remotion';
import { colors } from '../brand';

/**
 * Plum stage with a warm marquee glow from above and the site's paper texture.
 */
export const Backdrop: React.FC = () => {
    return (
        <AbsoluteFill style={{ background: colors.plum800 }}>
            <AbsoluteFill
                style={{
                    background: 'radial-gradient(ellipse 90% 40% at 50% 0%, rgba(244, 184, 82, 0.16), rgba(244, 184, 82, 0) 70%)',
                }}
            />
            <AbsoluteFill
                style={{
                    backgroundImage: `url('${staticFile('images/texture-paper.svg')}')`,
                    backgroundSize: 400,
                    opacity: 0.35,
                    mixBlendMode: 'overlay',
                }}
            />
        </AbsoluteFill>
    );
};
