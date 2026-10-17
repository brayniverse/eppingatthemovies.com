import { AbsoluteFill, interpolate, OffthreadVideo, Sequence, staticFile, useCurrentFrame } from 'remotion';
import { FilmTreatment } from '../components/FilmTreatment';
import { Intertitle } from '../components/Intertitle';
import {  shots } from './beats';
import type {ShotId} from './beats';
import { clips } from './clips';
import { useScreening } from '../screening';

/** Each shot fades up from black over a few frames, like a splice. */
const SpliceIn: React.FC<{ children: React.ReactNode }> = ({ children }) => {
    const frame = useCurrentFrame();

    return <AbsoluteFill style={{ opacity: interpolate(frame, [0, 4], [0, 1], { extrapolateRight: 'clamp' }) }}>{children}</AbsoluteFill>;
};

const Card: React.FC<{ id: ShotId; width: number; height: number }> = ({ id, width, height }) => {
    const event = useScreening();
    const size = { width, height };

    switch (id) {
        case 'presents':
            return <Intertitle {...size} showTree eyebrow="presents" headline="A New Year's Screening" />;
        case 'title':
            return <Intertitle {...size} eyebrow={`${event.cast[0]} in`} headline={event.title} caps sub={String(event.year)} />;
        case 'piano':
            return <Intertitle {...size} eyebrow="with live piano accompaniment by" headline={event.accompaniment} caps />;
        case 'details':
            return (
                <Intertitle
                    {...size}
                    eyebrow={`${event.venue}, Epping`}
                    headline={event.dateLong}
                    sub={`Doors ${event.doorsTime} · Film ${event.filmTime} · ${event.price}`}
                />
            );
        default:
            return null;
    }
};

/**
 * The 4:3 "cinema screen" that plays the running order: intertitle cards and film clips,
 * all through the old-film treatment.
 */
export const SilentScreen: React.FC<{ width: number }> = ({ width }) => {
    const height = Math.round(width * 0.75);

    return (
        <div style={{ position: 'relative', width, height, overflow: 'hidden', background: '#000' }}>
            {shots.map((shot) => {
                const clip = clips[shot.id];

                return (
                    <Sequence key={shot.id} from={shot.from} durationInFrames={shot.to - shot.from} name={shot.id}>
                        <SpliceIn>
                            {clip ? (
                                <FilmTreatment>
                                    <OffthreadVideo src={staticFile(clip.src)} muted style={{ width: '100%', height: '100%', objectFit: 'cover' }} />
                                </FilmTreatment>
                            ) : (
                                <FilmTreatment grayscale={false} strength={0.7}>
                                    <Card id={shot.id} width={width} height={height} />
                                </FilmTreatment>
                            )}
                        </SpliceIn>
                    </Sequence>
                );
            })}
        </div>
    );
};
