import { AbsoluteFill } from 'remotion';
import { capsTracking, colors, fonts } from './brand';
import { AwningBand } from './components/AwningBand';
import { Backdrop } from './components/Backdrop';
import { BulbRow } from './components/BulbRow';
import { FilmPoster } from './components/FilmPoster';
import { PortraitWash } from './components/Intro';
import { TicketCard } from './components/TicketCard';
import { Wordmark } from './components/Wordmark';
import { credits, starring, titleSize, useScreening } from './screening';

/**
 * 2:1 Eventbrite event image. It lives on the booking page, so there's no call to action.
 */
export const EventbriteBanner: React.FC = () => {
    const screening = useScreening();
    const cast = starring(screening);

    return (
        <AbsoluteFill style={{ fontFamily: fonts.body }}>
            <Backdrop />
            <PortraitWash
                top={-200}
                opacity={0.3}
                gradient={`linear-gradient(to right, ${colors.plum800} 28%, ${colors.plum800}99 55%, ${colors.plum800}66 72%, ${colors.plum800} 90%), linear-gradient(to bottom, ${colors.plum800}00 60%, ${colors.plum800} 95%)`}
            />

            <div style={{ position: 'absolute', top: 0, left: 0, right: 0 }}>
                <AwningBand height={48} />
            </div>
            <div style={{ position: 'absolute', top: 76, left: 0, right: 0 }}>
                <BulbRow count={27} size={16} gap={60} />
            </div>

            <div style={{ position: 'absolute', top: 150, left: 140 }}>
                <FilmPoster film={screening} width={560} />
            </div>

            <div style={{ position: 'absolute', top: 160, left: 820, right: 140 }}>
                <div style={{ display: 'flex', alignItems: 'center', gap: 22 }}>
                    <Wordmark size={44} />
                    <span style={{ fontFamily: fonts.display, fontStyle: 'italic', fontSize: 44, color: colors.marquee400 }}>
                        presents
                    </span>
                </div>
                <div
                    style={{
                        fontFamily: fonts.display,
                        fontStyle: 'italic',
                        fontWeight: 700,
                        fontSize: titleSize(screening.title, { max: 118, width: 1200, lines: 2, min: 64 }),
                        lineHeight: 1.05,
                        letterSpacing: '-0.02em',
                        color: colors.cream50,
                        margin: '34px 0 14px',
                    }}
                >
                    {screening.title}
                </div>
                <div style={{ fontStyle: 'italic', fontSize: 36, color: 'rgba(245, 236, 217, 0.75)' }}>
                    {credits(screening)}
                </div>
                {cast && <div style={{ fontSize: 36, color: 'rgba(245, 236, 217, 0.85)', marginTop: 10 }}>
                    <span style={{ fontWeight: 600, fontSize: 26, letterSpacing: capsTracking, textTransform: 'uppercase', color: colors.marquee500, marginRight: 16 }}>
                        Starring
                    </span>
                    <span style={{ fontFamily: fonts.display, fontStyle: 'italic', fontWeight: 700, color: colors.cream50 }}>
                        {cast}
                    </span>
                </div>}
            </div>

            <div style={{ position: 'absolute', top: 590, left: 820 }}>
                <TicketCard film={screening} width={880} notchColor={colors.plum800} />
            </div>

            <div style={{ position: 'absolute', bottom: 0, left: 0, right: 0 }}>
                <AwningBand height={28} offset={60} />
            </div>
        </AbsoluteFill>
    );
};
