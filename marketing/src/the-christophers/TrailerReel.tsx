import { AbsoluteFill, Audio, Freeze, interpolate, OffthreadVideo, Sequence, staticFile, useCurrentFrame, useVideoConfig } from 'remotion';
import { ctaGlow, fade, springAt } from '../animation';
import { capsTracking, colors, fonts } from '../brand';
import { AwningBand } from '../components/AwningBand';
import { Backdrop } from '../components/Backdrop';
import { BulbRow } from '../components/BulbRow';
import { FilmPoster } from '../components/FilmPoster';
import { MarqueeButton } from '../components/MarqueeButton';
import { TicketCard } from '../components/TicketCard';
import { Wordmark } from '../components/Wordmark';
import { violinButtonAt } from '../Soundtrack';
import type { ClipId } from './beats';
import { ctaIn, detailsFrom, posterIn, shots, ticketIn } from './beats';
import { PaintedCanvas, posterPainting } from './PaintedCanvas';
import { bookingLabel, screening } from './screening';
import { subtitles } from './subtitles';

/** The footage runs the full width of the frame, uncropped at 16:9. */
const footage = { top: 600, width: 1080, height: 608 };

const clamp = { extrapolateLeft: 'clamp', extrapolateRight: 'clamp' } as const;

/** Just enough zoom to push the trailer's own thin letterbox bars out of frame. */
const trailerZoom = 1.05;

/** Frames each trailer clip's audio takes to fade in and out at the cut. */
const audioFade = 5;

/**
 * The projector runs throughout: up under the titles and details, and down while the trailer
 * is talking, so the cuts between clips are less noticeable. The violin cue from the first post
 * for the film plays from the top, ducked under the dialogue, and its final hit lands on the
 * booking button as it did there.
 */
const Soundtrack: React.FC = () => {
    const { fps, durationInFrames } = useVideoConfig();
    const bedFrom = 20;
    const violinButton = Math.round(violinButtonAt * fps);
    const violinFrom = Math.max(0, ctaIn - violinButton);
    const violinTrimBefore = Math.max(0, violinButton - ctaIn);

    const trailerPlaying = (frame: number): number =>
        Math.max(...shots.map((shot) => interpolate(frame, [shot.clipFrom - 8, shot.clipFrom, shot.clipTo - 4, shot.clipTo + 8], [0, 1, 1, 0], clamp)));

    return (
        <>
            <Sequence from={violinFrom} name="Violin cue">
                <Audio
                    src={staticFile('audio/violin-cue.mp3')}
                    trimBefore={violinTrimBefore}
                    volume={(f) => (0.65 - 0.4 * trailerPlaying(f + violinFrom)) * interpolate(f, [0, 10], [0, 1], clamp)}
                />
            </Sequence>

            <Sequence from={0} durationInFrames={80} name="Projector start">
                <Audio src={staticFile('audio/projector-start.mp3')} volume={(f) => 0.6 * interpolate(f, [0, 8, 55, 80], [0, 1, 1, 0], clamp)} />
            </Sequence>

            <Sequence from={bedFrom} name="Projector bed">
                <Audio
                    src={staticFile('audio/projector-running.mp3')}
                    trimBefore={Math.round(1.5 * fps)}
                    loop
                    volume={(f) =>
                        (0.45 - 0.23 * trailerPlaying(f + bedFrom)) *
                        interpolate(f, [0, 30], [0, 1], clamp) *
                        interpolate(f + bedFrom, [durationInFrames - fps, durationInFrames], [1, 0], clamp)
                    }
                />
            </Sequence>
        </>
    );
};

/**
 * The poster's painted portrait, darkened and softened behind our titles.
 */
const PaintedBackdrop: React.FC<{ children: React.ReactNode }> = ({ children }) => {
    return (
        <AbsoluteFill>
            <AbsoluteFill style={{ ...posterPainting(330), filter: 'blur(8px) brightness(0.38)', transform: 'scale(1.06)' }} />
            <AbsoluteFill
                style={{
                    display: 'flex',
                    flexDirection: 'column',
                    alignItems: 'center',
                    justifyContent: 'center',
                    gap: 18,
                    padding: '0 80px',
                    textAlign: 'center',
                    color: colors.cream50,
                }}
            >
                {children}
            </AbsoluteFill>
        </AbsoluteFill>
    );
};

const headline: React.CSSProperties = { fontFamily: fonts.display, fontSize: 76, lineHeight: 1.18, textWrap: 'balance' };
const gold: React.CSSProperties = { fontStyle: 'italic', fontWeight: 700, color: colors.marquee400 };

/** The title that leads into each clip. */
const titles: Record<ClipId, React.ReactNode> = {
    pub: (
        <div style={headline}>
            Missed <span style={gold}>The Christophers</span> at the cinema?
        </div>
    ),
    stairs: (
        <div style={headline}>
            Come join the community screening at <span style={gold}>{screening.venue}</span>
        </div>
    ),
    'title-and-joke': (
        <>
            <div style={{ fontFamily: fonts.display, fontStyle: 'italic', fontSize: 44 }}>Brought to you by</div>
            <Wordmark size={64} />
        </>
    ),
};

/**
 * Our title, rising in as it starts and cutting hard to the clip's picture: fading out would
 * reveal the trailer's shot from before `pictureAt`, such as the distributor's logo.
 */
const Title: React.FC<{ children: React.ReactNode }> = ({ children }) => {
    const frame = useCurrentFrame();
    const rise = fade(frame, 0, 18);

    return (
        <AbsoluteFill>
            <PaintedBackdrop>
                <div style={{ opacity: rise, transform: `translateY(${(1 - rise) * 20}px)`, display: 'flex', flexDirection: 'column', alignItems: 'center', gap: 18 }}>
                    {children}
                </div>
            </PaintedBackdrop>
        </AbsoluteFill>
    );
};

/** A line of dialogue beneath the footage, with a quick fade so it doesn't pop. */
const Subtitle: React.FC<{ length: number; text: string }> = ({ length, text }) => {
    const frame = useCurrentFrame();

    return (
        <div
            style={{
                position: 'absolute',
                top: footage.top + footage.height + 70,
                left: 70,
                right: 70,
                textAlign: 'center',
                textWrap: 'balance',
                fontWeight: 600,
                fontSize: 46,
                lineHeight: 1.25,
                color: colors.cream50,
                opacity: interpolate(frame, [0, 3, length - 3, length], [0, 1, 1, 0], clamp),
            }}
        >
            {text}
        </div>
    );
};

/** Every clip's subtitles, placed on the Reel's timeline. */
const Subtitles: React.FC = () => {
    const { fps } = useVideoConfig();

    return (
        <>
            {shots.flatMap((shot) =>
                subtitles[shot.clip.id].map((line) => {
                    const from = shot.clipFrom + Math.round(line.from * fps);
                    const length = Math.round(line.to * fps) - Math.round(line.from * fps);

                    return (
                        <Sequence key={`${shot.clip.id}-${line.from}`} from={from} durationInFrames={length} name={`Subtitle: ${line.text}`}>
                            <Subtitle length={length} text={line.text} />
                        </Sequence>
                    );
                }),
            )}
        </>
    );
};

/**
 * One trailer clip: its audio plays to the end, while its picture holds on its last frame once
 * `pictureTo` is reached, so the trailer's next shot never shows.
 */
const ClipFootage: React.FC<{ shot: (typeof shots)[number] }> = ({ shot }) => {
    const length = shot.clipTo - shot.clipFrom;
    const lastPictureFrame = shot.pictureTo - shot.clipFrom - 1;

    return (
        <>
            <Audio src={staticFile(shot.clip.src)} volume={(f) => interpolate(f, [0, audioFade, length - audioFade, length], [0, 1, 1, 0], clamp)} />
            <Freeze frame={lastPictureFrame} active={(f) => f >= lastPictureFrame}>
                <OffthreadVideo
                    src={staticFile(shot.clip.src)}
                    muted
                    style={{ width: '100%', height: '100%', objectFit: 'cover', transform: `scale(${trailerZoom})` }}
                />
            </Freeze>
        </>
    );
};

export type TrailerReelProps = { ctaHint: string };

/**
 * A second promo for The Christophers, for people who missed it at the cinema: three of the
 * trailer's story beats spliced between our titles, painted onto the EATM frame, then the same
 * poster, ticket and booking button the first post ended on. Each clip's audio starts under
 * the title before it.
 *
 *   npx remotion render Christophers-InstagramReel out/the-christophers-trailer/instagram-reel.mp4 --codec=h264
 *   npx remotion render Christophers-FacebookReel out/the-christophers-trailer/facebook-reel.mp4 --codec=h264
 */
export const TrailerReel: React.FC<TrailerReelProps> = ({ ctaHint }) => {
    const frame = useCurrentFrame();
    const { fps, width } = useVideoConfig();

    const awningDrop = fade(frame, 0, 15);
    const bulbsLit = interpolate(frame, [6, 45], [0, 15], clamp);
    const chase = frame >= ctaIn && Math.floor(frame / 8) % 2 === 1;
    const trailerOut = fade(frame, detailsFrom, detailsFrom + 10);
    const canvasIn = fade(frame, 0, 18) * (1 - trailerOut);
    const posterEnter = springAt(frame, fps, posterIn, 16);
    const ticketEnter = springAt(frame, fps, ticketIn, 15);
    const ticketRows = [0, 1, 2].map((i) => fade(frame, ticketIn + 14 + i * 10, ticketIn + 34 + i * 10));
    const ctaEnter = springAt(frame, fps, ctaIn, 11);
    const ctaHintIn = fade(frame, ctaIn + 18, ctaIn + 36);

    return (
        <AbsoluteFill style={{ fontFamily: fonts.body }}>
            <Soundtrack />
            <Backdrop />

            <div style={{ position: 'absolute', top: 0, left: 0, right: 0, transform: `translateY(${(awningDrop - 1) * 70}px)` }}>
                <AwningBand height={56} />
            </div>
            <div style={{ position: 'absolute', top: 96, left: 0, right: 0 }}>
                <BulbRow count={15} size={22} gap={46} lit={bulbsLit} chase={chase} />
            </div>

            <div style={{ position: 'absolute', top: 330, left: 0, right: 0, display: 'flex', justifyContent: 'center', opacity: fade(frame, 6, 24) * (1 - trailerOut) }}>
                <Wordmark size={56} />
            </div>

            <div style={{ position: 'absolute', top: footage.top, left: 0, opacity: canvasIn }}>
                <PaintedCanvas width={footage.width} height={footage.height}>
                    {shots.map((shot) => (
                        <Sequence key={shot.clip.id} from={shot.clipFrom} durationInFrames={shot.clipTo - shot.clipFrom} name={shot.clip.id}>
                            <ClipFootage shot={shot} />
                        </Sequence>
                    ))}
                    {shots.map((shot) => (
                        <Sequence key={`${shot.clip.id}-title`} from={shot.titleFrom} durationInFrames={shot.pictureFrom - shot.titleFrom} name={`${shot.clip.id} title`}>
                            <Title>{titles[shot.clip.id]}</Title>
                        </Sequence>
                    ))}
                </PaintedCanvas>
            </div>

            <Subtitles />

            {frame >= posterIn && (
                <div
                    style={{
                        position: 'absolute',
                        top: 250,
                        left: (width - 330) / 2,
                        opacity: posterEnter,
                        transform: `translateY(${(1 - posterEnter) * 220}px) scale(${0.94 + posterEnter * 0.06})`,
                        transformOrigin: 'center top',
                    }}
                >
                    <FilmPoster film={screening} width={330} zoom={1.06} />
                </div>
            )}

            {frame >= ticketIn && (
                <div
                    style={{
                        position: 'absolute',
                        top: 840,
                        left: (width - 960) / 2,
                        opacity: ticketEnter,
                        transform: `translateY(${(1 - ticketEnter) * 260}px) rotate(${(1 - ticketEnter) * -4}deg)`,
                    }}
                >
                    <TicketCard film={screening} width={960} notchColor={colors.plum800} rowProgress={ticketRows} />
                </div>
            )}

            {frame >= ctaIn && (
                <div style={{ position: 'absolute', top: 1370, left: 0, right: 0, display: 'flex', flexDirection: 'column', alignItems: 'center', gap: 30 }}>
                    <div style={{ transform: `scale(${ctaEnter})` }}>
                        <MarqueeButton label={bookingLabel} glow={ctaGlow(frame, ctaIn)} />
                    </div>
                    <div style={{ opacity: ctaHintIn, fontWeight: 600, fontSize: 30, letterSpacing: capsTracking, textTransform: 'uppercase', color: colors.marquee400 }}>
                        {ctaHint}
                    </div>
                </div>
            )}

            <div style={{ position: 'absolute', bottom: 92, left: 0, right: 0 }}>
                <BulbRow count={15} size={22} gap={46} lit={bulbsLit} chase={!chase && frame >= ctaIn} />
            </div>
            <div style={{ position: 'absolute', bottom: 0, left: 0, right: 0, transform: `translateY(${(1 - awningDrop) * 70}px)` }}>
                <AwningBand height={56} offset={60} />
            </div>
        </AbsoluteFill>
    );
};
