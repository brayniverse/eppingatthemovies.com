import { AbsoluteFill, interpolate, useCurrentFrame, useVideoConfig } from 'remotion';
import { ctaGlow, fade, springAt } from './animation';
import { beats } from './beats';
import { capsTracking, colors, fonts } from './brand';
import { FeedLayout, feedPosterSlot } from './components/FeedLayout';
import { IntroPortrait, IntroTitles } from './components/Intro';
import { starring, useScreening } from './screening';
import { Soundtrack } from './Soundtrack';

export type FeedVideoProps = {
    /** Shown under the booking button, e.g. "Link in post" on Facebook. */
    ctaHint: string;
};

/** The poster's large, centred position before it glides into the feed layout. */
const posterHero = { left: 270, top: 200, width: 540 } as const;

/**
 * 4:5 feed video. Shares the Reel's beats and soundtrack, and finishes on the feed layout.
 */
export const ScreeningFeedVideo: React.FC<FeedVideoProps> = ({ ctaHint }) => {
    const cast = starring(useScreening());
    const frame = useCurrentFrame();
    const { fps } = useVideoConfig();

    const posterEnter = frame >= beats.posterIn ? springAt(frame, fps, beats.posterIn, 16) : 0;
    const posterSettle = springAt(frame, fps, beats.posterShrink, 18);
    const between = (key: 'left' | 'top' | 'width'): number =>
        interpolate(posterSettle, [0, 1], [posterHero[key], feedPosterSlot[key]]);

    const castIn = fade(frame, beats.castIn, beats.castIn + 22);
    const castOut = fade(frame, beats.castOut, beats.castOut + 12);
    const detailsStart = beats.posterShrink + 12;

    return (
        <AbsoluteFill>
            <Soundtrack />
            <FeedLayout
                ctaHint={ctaHint}
                awningDrop={fade(frame, 0, 15)}
                bulbsLit={interpolate(frame, [6, 45], [0, 15], { extrapolateLeft: 'clamp', extrapolateRight: 'clamp' })}
                chase={frame >= beats.ctaIn && Math.floor(frame / 8) % 2 === 1}
                wordmarkIn={fade(frame, beats.posterShrink + 6, beats.posterShrink + 26)}
                poster={{
                    left: between('left'),
                    top: between('top'),
                    width: between('width'),
                    zoom: interpolate(frame, [beats.posterIn, beats.posterShrink], [1, 1.06], {
                        extrapolateLeft: 'clamp',
                        extrapolateRight: 'clamp',
                    }),
                    enter: posterEnter,
                }}
                detailsIn={[0, 1, 2, 3].map((i) => fade(frame, detailsStart + i * 8, detailsStart + 22 + i * 8))}
                ticketEnter={frame >= beats.ticketIn ? springAt(frame, fps, beats.ticketIn, 15) : 0}
                ticketRows={[0, 1, 2].map((i) => fade(frame, beats.ticketIn + 14 + i * 10, beats.ticketIn + 34 + i * 10))}
                ctaEnter={springAt(frame, fps, beats.ctaIn, 11)}
                ctaHintIn={fade(frame, beats.ctaIn + 18, beats.ctaIn + 36)}
                glow={ctaGlow(frame, beats.ctaIn)}
                background={<IntroPortrait />}
            >
                <IntroTitles scale={0.8} />

                {cast && frame >= beats.castIn && frame < beats.castOut + 12 && (
                    <div
                        style={{
                            position: 'absolute',
                            top: posterHero.top + posterHero.width * 1.5 + 44,
                            left: 0,
                            right: 0,
                            textAlign: 'center',
                            fontFamily: fonts.body,
                            opacity: castIn * (1 - castOut),
                            transform: `translateY(${(1 - castIn) * 24}px)`,
                        }}
                    >
                        <div
                            style={{
                                fontWeight: 600,
                                fontSize: 24,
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
                                fontSize: 50,
                                color: colors.cream50,
                                marginTop: 10,
                            }}
                        >
                            {cast}
                        </div>
                    </div>
                )}
            </FeedLayout>
        </AbsoluteFill>
    );
};
