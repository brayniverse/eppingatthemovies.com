import { Audio, interpolate, Sequence, staticFile, useVideoConfig } from 'remotion';
import { beats } from './beats';

/** Where the violin cue's final button hit sits in the source file, in seconds. */
export const violinButtonAt = 29.5;

const clamp = { extrapolateLeft: 'clamp', extrapolateRight: 'clamp' } as const;

/**
 * Cinema-sting mix: house lights clunk on, the projector spins up, a tape riser
 * leads into the poster reveal, and the violin cue's final hit lands on the call to action.
 */
export const Soundtrack: React.FC = () => {
    const { fps, durationInFrames } = useVideoConfig();
    const seconds = (value: number): number => Math.round(value * fps);

    const violinTrimBefore = seconds(violinButtonAt) - (beats.ctaIn - beats.posterIn);
    const bedStart = 60;

    return (
        <>
            <Sequence from={4} durationInFrames={seconds(2)} name="Light switch">
                <Audio src={staticFile('audio/light-switch.mp3')} volume={0.8} />
            </Sequence>

            <Sequence from={10} durationInFrames={100 - 10} name="Projector start">
                <Audio
                    src={staticFile('audio/projector-start.mp3')}
                    volume={(f) => 0.9 * interpolate(f, [0, 8, 70, 90], [0, 1, 1, 0], clamp)}
                />
            </Sequence>

            <Sequence from={35} durationInFrames={beats.posterIn + 6 - 35} name="Tape riser">
                <Audio
                    src={staticFile('audio/tape-fast-forward.mp3')}
                    trimBefore={seconds(2)}
                    volume={(f) => interpolate(f, [0, 30, 45, 51], [0, 0.8, 1, 0], clamp)}
                />
            </Sequence>

            <Sequence from={beats.posterIn} name="Violin cue">
                <Audio
                    src={staticFile('audio/violin-cue.mp3')}
                    trimBefore={violinTrimBefore}
                    volume={(f) => 0.75 * interpolate(f, [0, 6], [0, 1], clamp)}
                />
            </Sequence>

            <Sequence from={bedStart} name="Projector bed">
                <Audio
                    src={staticFile('audio/projector-running.mp3')}
                    trimBefore={seconds(1.5)}
                    volume={(f) =>
                        0.5 *
                        interpolate(
                            f,
                            [0, 30, durationInFrames - bedStart - 20, durationInFrames - bedStart],
                            [0, 1, 1, 0],
                            clamp,
                        )
                    }
                />
            </Sequence>
        </>
    );
};
