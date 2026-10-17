import { AbsoluteFill, Img, interpolate, useCurrentFrame } from 'remotion';
import { fade } from '../animation';
import { beats } from '../beats';
import { colors, fonts } from '../brand';
import { useScreening } from '../screening';
import { Wordmark } from './Wordmark';

/**
 * A still from the film (or else its poster) under a plum wash. `top` shifts the image up
 * as it pans and `gradient` sets the wash. Nothing shows for a film with neither.
 */
export const PortraitWash: React.FC<{ top: number; opacity: number; gradient?: string }> = ({
    top,
    opacity,
    gradient = `linear-gradient(to bottom, ${colors.plum800} 0%, ${colors.plum800}00 14%, ${colors.plum800}66 40%, ${colors.plum800} 68%)`,
}) => {
    const screening = useScreening();
    const image = screening.backdropUrl ?? screening.posterUrl;

    if (!image) {
        return null;
    }

    return (
        <AbsoluteFill style={{ opacity, overflow: 'hidden' }}>
            <Img
                src={image}
                style={{ position: 'absolute', top, left: 0, width: '100%', height: `calc(100% + ${-top + 100}px)`, objectFit: 'cover' }}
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
