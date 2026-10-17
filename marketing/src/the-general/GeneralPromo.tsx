import { AbsoluteFill, interpolate, useCurrentFrame, useVideoConfig } from 'remotion';
import { ctaGlow, fade, springAt } from '../animation';
import { capsTracking, colors, fonts } from '../brand';
import { AwningBand } from '../components/AwningBand';
import { Backdrop } from '../components/Backdrop';
import { BulbRow } from '../components/BulbRow';
import { MarqueeButton } from '../components/MarqueeButton';
import { Wordmark } from '../components/Wordmark';
import { ctaIn } from './beats';
import { useScreening } from '../screening';
import { ScreenFrame } from './ScreenFrame';
import { SilentScreen } from './SilentScreen';
import { Soundtrack } from './Soundtrack';

type Layout = {
    awning: number;
    bulbsTop: number;
    bulbSize: number;
    bulbGap: number;
    wordmarkTop: number;
    wordmarkSize: number;
    screen: { top: number; width: number };
    pianoTop: number;
    pianoSize: number;
    ctaTop: number;
    ctaScale: number;
    bottomAwning: number;
    bottomBulbs: boolean;
};

const layouts: Record<'reel' | 'feed', Layout> = {
    reel: {
        awning: 56,
        bulbsTop: 96,
        bulbSize: 22,
        bulbGap: 46,
        wordmarkTop: 250,
        wordmarkSize: 52,
        screen: { top: 470, width: 1000 },
        pianoTop: 1265,
        pianoSize: 46,
        ctaTop: 1375,
        ctaScale: 1,
        bottomAwning: 56,
        bottomBulbs: true,
    },
    feed: {
        awning: 40,
        bulbsTop: 66,
        bulbSize: 16,
        bulbGap: 50,
        wordmarkTop: 112,
        wordmarkSize: 38,
        screen: { top: 220, width: 960 },
        pianoTop: 966,
        pianoSize: 36,
        ctaTop: 1050,
        ctaScale: 0.8,
        bottomAwning: 28,
        bottomBulbs: false,
    },
};

export type GeneralPromoProps = { layout: 'reel' | 'feed'; ctaHint: string };

/**
 * The General's promo video: the silent "screen" inside the EATM frame,
 * with the piano credit beneath and the booking button at the end.
 */
export const GeneralPromo: React.FC<GeneralPromoProps> = ({ layout, ctaHint }) => {
    const event = useScreening();
    const frame = useCurrentFrame();
    const { fps, width } = useVideoConfig();
    const l = layouts[layout];

    const awningDrop = fade(frame, 0, 15);
    const bulbsLit = interpolate(frame, [6, 45], [0, 15], { extrapolateLeft: 'clamp', extrapolateRight: 'clamp' });
    const chase = frame >= ctaIn && Math.floor(frame / 8) % 2 === 1;
    const screenIn = fade(frame, 4, 24);
    const pianoIn = fade(frame, 30, 50);
    const ctaEnter = springAt(frame, fps, ctaIn, 11);
    const ctaHintIn = fade(frame, ctaIn + 18, ctaIn + 36);

    return (
        <AbsoluteFill style={{ fontFamily: fonts.body }}>
            <Soundtrack />
            <Backdrop />

            <div style={{ position: 'absolute', top: 0, left: 0, right: 0, transform: `translateY(${(awningDrop - 1) * 70}px)` }}>
                <AwningBand height={l.awning} />
            </div>
            <div style={{ position: 'absolute', top: l.bulbsTop, left: 0, right: 0 }}>
                <BulbRow count={15} size={l.bulbSize} gap={l.bulbGap} lit={bulbsLit} chase={chase} />
            </div>

            <div
                style={{
                    position: 'absolute',
                    top: l.wordmarkTop,
                    left: 0,
                    right: 0,
                    display: 'flex',
                    flexDirection: 'column',
                    alignItems: 'center',
                    gap: 14,
                    opacity: fade(frame, 10, 30),
                }}
            >
                <Wordmark size={l.wordmarkSize} />
                {layout === 'reel' && (
                    <div style={{ fontWeight: 600, fontSize: 28, letterSpacing: capsTracking, textTransform: 'uppercase', color: colors.marquee500 }}>
                        {`New Year at ${event.venue}`}
                    </div>
                )}
            </div>

            <div
                style={{
                    position: 'absolute',
                    top: l.screen.top,
                    left: (width - l.screen.width) / 2,
                    opacity: screenIn,
                    transform: `scale(${0.97 + screenIn * 0.03})`,
                }}
            >
                <ScreenFrame width={l.screen.width}>
                    <SilentScreen width={l.screen.width} />
                </ScreenFrame>
            </div>

            <div
                style={{
                    position: 'absolute',
                    top: l.pianoTop,
                    left: 0,
                    right: 0,
                    textAlign: 'center',
                    fontFamily: fonts.display,
                    fontStyle: 'italic',
                    fontSize: l.pianoSize,
                    color: colors.cream50,
                    opacity: pianoIn,
                }}
            >
                Live piano by <span style={{ fontWeight: 700, color: colors.marquee400 }}>{event.accompaniment}</span>
            </div>

            {frame >= ctaIn && (
                <div
                    style={{
                        position: 'absolute',
                        top: l.ctaTop,
                        left: 0,
                        right: 0,
                        display: 'flex',
                        flexDirection: 'column',
                        alignItems: 'center',
                        gap: 24 * l.ctaScale,
                    }}
                >
                    <div style={{ transform: `scale(${ctaEnter})` }}>
                        <MarqueeButton label="Book on Eventbrite" scale={l.ctaScale} glow={ctaGlow(frame, ctaIn)} />
                    </div>
                    <div
                        style={{
                            opacity: ctaHintIn,
                            fontWeight: 600,
                            fontSize: 30 * l.ctaScale,
                            letterSpacing: capsTracking,
                            textTransform: 'uppercase',
                            color: colors.marquee400,
                        }}
                    >
                        {ctaHint}
                    </div>
                </div>
            )}


            {l.bottomBulbs && (
                <div style={{ position: 'absolute', bottom: 92, left: 0, right: 0 }}>
                    <BulbRow count={15} size={l.bulbSize} gap={l.bulbGap} lit={bulbsLit} chase={!chase && frame >= ctaIn} />
                </div>
            )}
            <div style={{ position: 'absolute', bottom: 0, left: 0, right: 0, transform: `translateY(${(1 - awningDrop) * 70}px)` }}>
                <AwningBand height={l.bottomAwning} offset={60} />
            </div>
        </AbsoluteFill>
    );
};
