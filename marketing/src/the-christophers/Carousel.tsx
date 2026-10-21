import { AbsoluteFill, Img, staticFile } from 'remotion';
import { capsTracking, colors, fonts } from '../brand';
import { AwningBand } from '../components/AwningBand';
import { Backdrop } from '../components/Backdrop';
import { BulbRow } from '../components/BulbRow';
import { FilmPoster } from '../components/FilmPoster';
import { MarqueeButton } from '../components/MarqueeButton';
import { TicketCard } from '../components/TicketCard';
import { Wordmark } from '../components/Wordmark';
import { PaintedCanvas } from './PaintedCanvas';
import { bookingLabel, screening } from './screening';

/** The stills run the full width of the slide, uncropped at 16:9. */
const footage = { top: 430, width: 1080, height: 608 };

const headline: React.CSSProperties = { fontFamily: fonts.display, fontSize: 64, lineHeight: 1.2, textWrap: 'balance' };
const gold: React.CSSProperties = { fontStyle: 'italic', fontWeight: 700, color: colors.marquee400 };

/**
 * The four story slides, in order: a press still with a title above it and, after the hook,
 * a line of the trailer's dialogue below it.
 */
const stories = [
    {
        still: 'standoff',
        title: (
            <>
                Missed <span style={gold}>The Christophers</span> at the cinema?
            </>
        ),
        quote: null,
    },
    {
        still: 'studio',
        title: (
            <>
                <span style={gold}>Ian McKellen</span> and <span style={gold}>Michaela Coel</span>
            </>
        ),
        quote: "You said this was a restoration job, it's a forgery job.",
    },
    {
        still: 'julian',
        title: (
            <>
                Ian McKellen as the painter <span style={gold}>Julian Sklar</span>
            </>
        ),
        quote: 'You know, I was once in a throuple, back when it was merely called infidelity.',
    },
    {
        still: 'children',
        title: (
            <>
                Come join the community screening at <span style={gold}>{screening.venue}</span>
            </>
        ),
        quote: 'We know why you hate him.',
    },
] as const;

/** The marquee frame every slide shares, so the carousel reads as one strip as it's swiped. */
const Frame: React.FC<{ children: React.ReactNode }> = ({ children }) => {
    return (
        <AbsoluteFill style={{ fontFamily: fonts.body, color: colors.cream50 }}>
            <Backdrop />
            <div style={{ position: 'absolute', top: 0, left: 0, right: 0 }}>
                <AwningBand height={40} />
            </div>
            <div style={{ position: 'absolute', top: 66, left: 0, right: 0 }}>
                <BulbRow count={15} size={16} gap={50} />
            </div>
            {children}
            <div style={{ position: 'absolute', bottom: 54, left: 0, right: 0 }}>
                <BulbRow count={15} size={16} gap={50} />
            </div>
            <div style={{ position: 'absolute', bottom: 0, left: 0, right: 0 }}>
                <AwningBand height={28} offset={60} />
            </div>
        </AbsoluteFill>
    );
};

const Story: React.FC<(typeof stories)[number]> = ({ still, title, quote }) => {
    return (
        <Frame>
            <div style={{ position: 'absolute', top: 106, left: 0, right: 0, display: 'flex', justifyContent: 'center' }}>
                <Wordmark size={38} />
            </div>

            <div style={{ position: 'absolute', top: 160, height: footage.top - 34 - 160, left: 80, right: 80, display: 'flex', alignItems: 'center', justifyContent: 'center', textAlign: 'center' }}>
                <div style={headline}>{title}</div>
            </div>

            <div style={{ position: 'absolute', top: footage.top, left: 0 }}>
                <PaintedCanvas width={footage.width} height={footage.height}>
                    <Img src={staticFile(`images/the-christophers/${still}.jpg`)} style={{ width: '100%', height: '100%', objectFit: 'cover' }} />
                </PaintedCanvas>
            </div>

            <div
                style={{
                    position: 'absolute',
                    top: footage.top + footage.height + 34,
                    bottom: 100,
                    left: 80,
                    right: 80,
                    display: 'flex',
                    alignItems: 'center',
                    justifyContent: 'center',
                    textAlign: 'center',
                }}
            >
                {quote ? (
                    <div style={{ fontFamily: fonts.display, fontStyle: 'italic', fontSize: 40, lineHeight: 1.3, textWrap: 'balance' }}>“{quote}”</div>
                ) : (
                    <div style={{ fontWeight: 600, fontSize: 30, letterSpacing: capsTracking, textTransform: 'uppercase', color: colors.marquee400 }}>Swipe →</div>
                )}
            </div>
        </Frame>
    );
};

/** The last slide: the poster, the ticket and the booking button, as the first post ended. */
const Details: React.FC<{ ctaHint: string }> = ({ ctaHint }) => {
    return (
        <Frame>
            <div style={{ position: 'absolute', top: 104, left: 0, right: 0, display: 'flex', alignItems: 'center', justifyContent: 'center', gap: 18 }}>
                <div style={{ fontFamily: fonts.display, fontStyle: 'italic', fontSize: 30 }}>Brought to you by</div>
                <Wordmark size={38} />
            </div>

            <div style={{ position: 'absolute', top: 205, left: (1080 - 240) / 2 }}>
                <FilmPoster film={screening} width={240} zoom={1.06} />
            </div>

            <div style={{ position: 'absolute', top: 610, left: 130 }}>
                <TicketCard film={screening} width={820} notchColor={colors.plum800} />
            </div>

            <div style={{ position: 'absolute', top: 1040, left: 0, right: 0, display: 'flex', flexDirection: 'column', alignItems: 'center', gap: 22 }}>
                <MarqueeButton label={bookingLabel} scale={0.85} />
                <div style={{ fontWeight: 600, fontSize: 28, letterSpacing: capsTracking, textTransform: 'uppercase', color: colors.marquee400 }}>{ctaHint}</div>
            </div>
        </Frame>
    );
};

export const slideCount = stories.length + 1;

export type CarouselProps = { slide: number; ctaHint: string };

/**
 * A still carousel for The Christophers, in place of the trailer Reel: four press stills
 * painted onto the EATM frame with the Reel's titles and dialogue, then the details.
 * `slide` counts from 1.
 *
 *   npx remotion still Christophers-Carousel-1 out/the-christophers-carousel/01.png
 */
export const Carousel: React.FC<CarouselProps> = ({ slide, ctaHint }) => {
    const story = stories[slide - 1];

    return story ? <Story {...story} /> : <Details ctaHint={ctaHint} />;
};
