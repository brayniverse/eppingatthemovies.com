import { Audio, interpolate, Sequence, staticFile, useVideoConfig } from 'remotion';
import { ctaIn } from './beats';

/** Path under public/ of the piano accompaniment for the promo, or null to render without it. */
const pianoTrack: string | null = 'the-general/audio/piano.mp3';

/** Where the piano piece's final "button" chord sits in the source file, in seconds. */
const pianoButtonAt = 49.6;

const clamp = { extrapolateLeft: 'clamp', extrapolateRight: 'clamp' } as const;

/**
 * House lights and a running projector throughout, with the piano accompaniment on top.
 * The piano's final chord lands on the booking button.
 */
export const Soundtrack: React.FC = () => {
    const { fps, durationInFrames } = useVideoConfig();
    const fadeOut = (f: number, start: number, seconds: number): number =>
        interpolate(f, [durationInFrames - start - Math.round(seconds * fps), durationInFrames - start], [1, 0], clamp);

    /** The projector sits under the piano, then comes back up once the final chord has decayed. */
    const bedLevel = (frame: number): number =>
        pianoTrack ? interpolate(frame, [ctaIn + fps, ctaIn + 2 * fps], [0.45, 0.75], clamp) : 0.75;

    return (
        <>
            <Sequence from={4} durationInFrames={2 * fps} name="Light switch">
                <Audio src={staticFile('audio/light-switch.mp3')} volume={0.8} />
            </Sequence>

            <Sequence from={10} durationInFrames={80} name="Projector start">
                <Audio
                    src={staticFile('audio/projector-start.mp3')}
                    volume={(f) => 0.8 * interpolate(f, [0, 8, 55, 80], [0, 1, 1, 0], clamp)}
                />
            </Sequence>

            <Sequence from={50} name="Projector bed">
                <Audio
                    src={staticFile('audio/projector-running.mp3')}
                    trimBefore={Math.round(1.5 * fps)}
                    loop
                    volume={(f) => bedLevel(f + 50) * interpolate(f, [0, 30], [0, 1], clamp) * fadeOut(f, 50, 1)}
                />
            </Sequence>

            {pianoTrack && (
                <Sequence from={0} name="Piano">
                    <Audio
                        src={staticFile(pianoTrack)}
                        trimBefore={Math.round(pianoButtonAt * fps) - ctaIn}
                        volume={(f) => 0.7 * interpolate(f, [0, fps], [0, 1], clamp)}
                    />
                </Sequence>
            )}
        </>
    );
};
