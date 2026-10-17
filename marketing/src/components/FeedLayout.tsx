import { AbsoluteFill } from 'remotion';
import { capsTracking, colors, fonts } from '../brand';
import { bookingLabel, credits, starring, titleSize, useScreening } from '../screening';
import { AwningBand } from './AwningBand';
import { Backdrop } from './Backdrop';
import { BulbRow } from './BulbRow';
import { FilmPoster } from './FilmPoster';
import { MarqueeButton } from './MarqueeButton';
import { TicketCard } from './TicketCard';
import { Wordmark } from './Wordmark';

export type PosterBox = { left: number; top: number; width: number; zoom: number; enter: number };

export type FeedLayoutProps = {
    ctaHint: string;
    awningDrop?: number;
    bulbsLit?: number;
    chase?: boolean;
    wordmarkIn?: number;
    poster?: PosterBox;
    /** Progress for each line of the details column: eyebrow, title, meta, cast. */
    detailsIn?: number[];
    ticketEnter?: number;
    ticketRows?: number[];
    ctaEnter?: number;
    ctaHintIn?: number;
    glow?: number;
    /** Rendered between the backdrop and the layout, e.g. the intro's portrait wash. */
    background?: React.ReactNode;
    /** Rendered above the layout and below the awnings, e.g. intro titles. */
    children?: React.ReactNode;
};

export const feedPosterSlot: PosterBox = { left: 80, top: 252, width: 370, zoom: 1, enter: 1 };

/**
 * The 4:5 feed composition. Every animation input defaults to its finished state,
 * so the still post and the last frame of the feed video are identical.
 */
export const FeedLayout: React.FC<FeedLayoutProps> = ({
    ctaHint,
    awningDrop = 1,
    bulbsLit = 15,
    chase = false,
    wordmarkIn = 1,
    poster = feedPosterSlot,
    detailsIn = [1, 1, 1, 1],
    ticketEnter = 1,
    ticketRows = [1, 1, 1],
    ctaEnter = 1,
    ctaHintIn = 1,
    glow = 0.8,
    background,
    children,
}) => {
    const screening = useScreening();
    const cast = starring(screening);

    const line = (index: number): React.CSSProperties => ({
        opacity: detailsIn[index] ?? 1,
        transform: `translateX(${(1 - (detailsIn[index] ?? 1)) * 40}px)`,
    });

    return (
        <AbsoluteFill style={{ fontFamily: fonts.body }}>
            <Backdrop />
            {background}

            <div style={{ position: 'absolute', top: 0, left: 0, right: 0, transform: `translateY(${(awningDrop - 1) * 50}px)` }}>
                <AwningBand height={40} />
            </div>
            <div style={{ position: 'absolute', top: 66, left: 0, right: 0 }}>
                <BulbRow count={15} size={16} gap={50} lit={bulbsLit} chase={chase} />
            </div>

            <div
                style={{
                    position: 'absolute',
                    top: 118,
                    left: 0,
                    right: 0,
                    display: 'flex',
                    justifyContent: 'center',
                    opacity: wordmarkIn,
                    transform: `translateY(${(1 - wordmarkIn) * -20}px)`,
                }}
            >
                <Wordmark size={40} />
            </div>

            {poster.enter > 0 && (
                <div
                    style={{
                        position: 'absolute',
                        top: poster.top,
                        left: poster.left,
                        opacity: poster.enter,
                        transform: `translateY(${(1 - poster.enter) * 180}px) scale(${0.94 + poster.enter * 0.06})`,
                        transformOrigin: 'center top',
                    }}
                >
                    <FilmPoster film={screening} width={poster.width} zoom={poster.zoom} />
                </div>
            )}

            <div style={{ position: 'absolute', top: 262, left: 500, right: 70 }}>
                <div
                    style={{
                        ...line(0),
                        fontWeight: 600,
                        fontSize: 24,
                        letterSpacing: capsTracking,
                        textTransform: 'uppercase',
                        color: colors.marquee500,
                    }}
                >
                    Next screening
                </div>
                <div
                    style={{
                        ...line(1),
                        fontFamily: fonts.display,
                        fontStyle: 'italic',
                        fontWeight: 700,
                        fontSize: titleSize(screening.title, { max: 72, width: 510, lines: 3, min: 48 }),
                        lineHeight: 1,
                        letterSpacing: '-0.02em',
                        color: colors.cream50,
                        margin: '16px 0 14px',
                    }}
                >
                    {screening.title}
                </div>
                <div style={{ ...line(2), fontStyle: 'italic', fontSize: 28, color: 'rgba(245, 236, 217, 0.75)' }}>
                    {credits(screening)}
                </div>
                {cast && <div style={line(3)}>
                    <div style={{ fontSize: 26, color: 'rgba(245, 236, 217, 0.8)', marginTop: 22 }}>Starring</div>
                    <div
                        style={{
                            fontFamily: fonts.display,
                            fontStyle: 'italic',
                            fontWeight: 700,
                            fontSize: 30,
                            lineHeight: 1.3,
                            color: colors.cream50,
                        }}
                    >
                        {cast}
                    </div>
                </div>}
                <div style={{ marginTop: 34, transform: `scale(${ctaEnter})`, transformOrigin: 'left center' }}>
                    <MarqueeButton label={bookingLabel(screening)} scale={0.6} glow={glow} />
                </div>
                <div
                    style={{
                        opacity: ctaHintIn,
                        marginTop: 16,
                        marginLeft: 8,
                        fontWeight: 600,
                        fontSize: 20,
                        letterSpacing: capsTracking,
                        textTransform: 'uppercase',
                        color: colors.marquee400,
                    }}
                >
                    {ctaHint}
                </div>
            </div>

            {ticketEnter > 0 && (
                <div
                    style={{
                        position: 'absolute',
                        top: 862,
                        left: 110,
                        opacity: ticketEnter,
                        transform: `translateY(${(1 - ticketEnter) * 200}px) rotate(${(1 - ticketEnter) * -4}deg)`,
                    }}
                >
                    <TicketCard film={screening} width={860} notchColor={colors.plum800} rowProgress={ticketRows} />
                </div>
            )}

            {children}

            <div style={{ position: 'absolute', bottom: 0, left: 0, right: 0, transform: `translateY(${(1 - awningDrop) * 40}px)` }}>
                <AwningBand height={28} offset={60} />
            </div>
        </AbsoluteFill>
    );
};
