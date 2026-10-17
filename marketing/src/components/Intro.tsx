import { AbsoluteFill, Img, interpolate, staticFile, useCurrentFrame } from 'remotion';
import { fade } from '../animation';
import { beats } from '../beats';
import { colors, fonts } from '../brand';
import { screening } from '../screening';
import { Wordmark } from './Wordmark';

/**
 * The painted portrait from the poster under a plum wash. `top` shifts the image
 * (negative values skip the poster's critic quote) and `gradient` sets the wash.
 */
export const PortraitWash: React.FC<{ top: number; opacity: number; imageWidth?: number; gradient?: string }> = ({
    top,
    opacity,
    imageWidth = 2000,
    gradient = `linear-gradient(to bottom, ${colors.plum800} 0%, ${colors.plum800}00 14%, ${colors.plum800}66 40%, ${colors.plum800} 68%)`,
}) => {
    return (
        <AbsoluteFill style={{ opacity, overflow: 'hidden' }}>
            <Img
                src={staticFile(screening.posterImage)}
                style={{ position: 'absolute', top, left: '50%', width: imageWidth, transform: 'translateX(-50%)' }}
            />
            <AbsoluteFill style={{ background: gradient }} />
        </AbsoluteFill>
    );
};

/**
 * The portrait wash panning behind the intro, fading out as the poster arrives.
 */
export const IntroPortrait: React.FC = () => {
    const frame = useCurrentFrame();

    if (frame >= beats.posterIn + 20) {
        return null;
    }

    /** Starts below the poster's critic quote so only the painted portrait shows. */
    const pan = interpolate(frame, [0, beats.posterIn + 20], [-290, -410]);
    const out = fade(frame, beats.introOut, beats.posterIn + 20);

    return <PortraitWash top={pan} opacity={0.35 * (1 - out) * fade(frame, 0, 20)} />;
};

/**
 * "Epping at the Movies … presents", centred, fading up and away before the poster.
 */
export const IntroTitles: React.FC<{ scale?: number }> = ({ scale = 1 }) => {
    const frame = useCurrentFrame();

    if (frame >= beats.introOut + 14) {
        return null;
    }

    const titlesIn = fade(frame, 15, 40);
    const presentsIn = fade(frame, 34, 54);
    const out = fade(frame, beats.introOut, beats.introOut + 14);

    return (
        <AbsoluteFill
            style={{
                alignItems: 'center',
                justifyContent: 'center',
                gap: 44 * scale,
                opacity: 1 - out,
                transform: `translateY(${-out * 60}px)`,
            }}
        >
            <div style={{ opacity: titlesIn, transform: `translateY(${(1 - titlesIn) * 30}px)` }}>
                <Wordmark size={66 * scale} />
            </div>
            <div
                style={{
                    width: interpolate(presentsIn, [0, 1], [0, 360 * scale]),
                    height: 3,
                    background: colors.marquee500,
                    boxShadow: '0 0 16px rgba(244, 184, 82, 0.6)',
                }}
            />
            <div
                style={{
                    fontFamily: fonts.display,
                    fontStyle: 'italic',
                    fontSize: 60 * scale,
                    color: colors.marquee400,
                    opacity: presentsIn,
                }}
            >
                presents
            </div>
        </AbsoluteFill>
    );
};
