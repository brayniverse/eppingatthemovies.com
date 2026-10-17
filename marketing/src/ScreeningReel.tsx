import { AbsoluteFill, interpolate, useCurrentFrame, useVideoConfig } from 'remotion';
import { ctaGlow, fade, springAt } from './animation';
import { beats } from './beats';
import { capsTracking, colors, fonts } from './brand';
import { AwningBand } from './components/AwningBand';
import { Backdrop } from './components/Backdrop';
import { BulbRow } from './components/BulbRow';
import { FilmPoster } from './components/FilmPoster';
import { IntroPortrait, IntroTitles } from './components/Intro';
import { MarqueeButton } from './components/MarqueeButton';
import { TicketCard } from './components/TicketCard';
import { bookingLabel, starring, useScreening } from './screening';
import { Soundtrack } from './Soundtrack';

export type ReelProps = {
    /** Shown under the booking button, e.g. "Link in bio" on Instagram. */
    ctaHint: string;
};

export const ScreeningReel: React.FC<ReelProps> = ({ ctaHint }) => {
    const screening = useScreening();
    const cast = starring(screening);
    const frame = useCurrentFrame();
    const { fps, width } = useVideoConfig();

    const awningDrop = fade(frame, 0, 15);
    const bulbsLit = interpolate(frame, [6, 45], [0, 15], { extrapolateLeft: 'clamp', extrapolateRight: 'clamp' });
    const isChasing = frame >= beats.ctaIn && Math.floor(frame / 8) % 2 === 1;

    const posterEnter = springAt(frame, fps, beats.posterIn, 16);
    const posterShrink = springAt(frame, fps, beats.posterShrink, 18);
    const posterWidth = interpolate(posterShrink, [0, 1], [600, 330]);
    const posterTop = interpolate(posterShrink, [0, 1], [260, 250]);

    const posterZoom = interpolate(frame, [beats.posterIn, beats.posterShrink], [1, 1.06], {
        extrapolateLeft: 'clamp',
        extrapolateRight: 'clamp',
    });
    const castIn = fade(frame, beats.castIn, beats.castIn + 22);
    const castOut = fade(frame, beats.castOut, beats.castOut + 12);

    const ticketEnter = springAt(frame, fps, beats.ticketIn, 15);
    const ticketRows = [0, 1, 2].map((i) => fade(frame, beats.ticketIn + 14 + i * 10, beats.ticketIn + 34 + i * 10));

    const ctaEnter = springAt(frame, fps, beats.ctaIn, 11);
    const glow = ctaGlow(frame, beats.ctaIn);
    const ctaHintIn = fade(frame, beats.ctaIn + 18, beats.ctaIn + 36);

    return (
        <AbsoluteFill style={{ fontFamily: fonts.body }}>
            <Soundtrack />
            <Backdrop />
            <IntroPortrait />

            <div style={{ position: 'absolute', top: 0, left: 0, right: 0, transform: `translateY(${(awningDrop - 1) * 70}px)` }}>
                <AwningBand height={56} />
            </div>
            <div style={{ position: 'absolute', top: 96, left: 0, right: 0 }}>
                <BulbRow count={15} size={22} gap={46} lit={bulbsLit} chase={isChasing} />
            </div>

            <IntroTitles />

            {frame >= beats.posterIn && (
                <div
                    style={{
                        position: 'absolute',
                        top: posterTop,
                        left: (width - posterWidth) / 2,
                        opacity: posterEnter,
                        transform: `translateY(${(1 - posterEnter) * 220}px) scale(${0.94 + posterEnter * 0.06})`,
                        transformOrigin: 'center top',
                    }}
                >
                    <FilmPoster film={screening} width={posterWidth} zoom={posterZoom} />
                </div>
            )}

            {cast && frame >= beats.castIn && frame < beats.castOut + 12 && (
                <div
                    style={{
                        position: 'absolute',
                        top: 1222,
                        left: 0,
                        right: 0,
                        textAlign: 'center',
                        opacity: castIn * (1 - castOut),
                        transform: `translateY(${(1 - castIn) * 24}px)`,
                    }}
                >
                    <div
                        style={{
                            fontWeight: 600,
                            fontSize: 28,
                            letterSpacing: capsTracking,
                            textTransform: 'uppercase',
                            color: colors.marquee500,
                        }}
                    >
                        Starring
                    </div>
                    <div
                        style={{
                            fontFamily: fonts.display,
                            fontStyle: 'italic',
                            fontWeight: 700,
                            fontSize: 58,
                            color: colors.cream50,
                            marginTop: 14,
                        }}
                    >
                        {cast}
                    </div>
                </div>
            )}

            {frame >= beats.ticketIn && (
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

            {frame >= beats.ctaIn && (
                <div
                    style={{
                        position: 'absolute',
                        top: 1370,
                        left: 0,
                        right: 0,
                        display: 'flex',
                        flexDirection: 'column',
                        alignItems: 'center',
                        gap: 30,
                    }}
                >
                    <div style={{ transform: `scale(${ctaEnter})` }}>
                        <MarqueeButton label={bookingLabel(screening)} glow={glow} />
                    </div>
                    <div
                        style={{
                            opacity: ctaHintIn,
                            fontWeight: 600,
                            fontSize: 30,
                            letterSpacing: capsTracking,
                            textTransform: 'uppercase',
                            color: colors.marquee400,
                        }}
                    >
                        {ctaHint}
                    </div>
                </div>
            )}

            <div style={{ position: 'absolute', bottom: 92, left: 0, right: 0 }}>
                <BulbRow count={15} size={22} gap={46} lit={bulbsLit} chase={!isChasing && frame >= beats.ctaIn} />
            </div>
            <div style={{ position: 'absolute', bottom: 0, left: 0, right: 0, transform: `translateY(${(1 - awningDrop) * 70}px)` }}>
                <AwningBand height={56} offset={60} />
            </div>
        </AbsoluteFill>
    );
};
