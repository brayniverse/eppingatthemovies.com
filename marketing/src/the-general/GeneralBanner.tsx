import { AbsoluteFill } from 'remotion';
import { capsTracking, colors, fonts } from '../brand';
import { AwningBand } from '../components/AwningBand';
import { Backdrop } from '../components/Backdrop';
import { BulbRow } from '../components/BulbRow';
import { TicketCard } from '../components/TicketCard';
import { Wordmark } from '../components/Wordmark';
import { stills } from './clips';
import { useScreening } from '../screening';
import { StillScreen } from './StillScreen';

/**
 * 2:1 Eventbrite event image. It lives on the booking page, so there's no call to action.
 */
export const GeneralBanner: React.FC = () => {
    const event = useScreening();
    return (
        <AbsoluteFill style={{ fontFamily: fonts.body }}>
            <Backdrop />
            <div style={{ position: 'absolute', top: 0, left: 0, right: 0 }}>
                <AwningBand height={48} />
            </div>
            <div style={{ position: 'absolute', top: 76, left: 0, right: 0 }}>
                <BulbRow count={27} size={16} gap={60} />
            </div>

            <div style={{ position: 'absolute', top: 150, left: 110 }}>
                <StillScreen src={stills.locomotive} width={1080} />
            </div>

            <div style={{ position: 'absolute', top: 150, left: 1300, right: 110, color: colors.cream50 }}>
                <div style={{ display: 'flex', alignItems: 'center', gap: 18 }}>
                    <Wordmark size={36} />
                    <span style={{ fontFamily: fonts.display, fontStyle: 'italic', fontSize: 36, color: colors.marquee400 }}>presents</span>
                </div>
                <div
                    style={{
                        marginTop: 30,
                        fontWeight: 600,
                        fontSize: 26,
                        letterSpacing: capsTracking,
                        textTransform: 'uppercase',
                        color: colors.marquee500,
                    }}
                >
                    A New Year's Screening
                </div>
                <div style={{ fontFamily: fonts.display, fontStyle: 'italic', fontSize: 34, marginTop: 12 }}>{event.cast[0]} in</div>
                <div
                    style={{
                        fontFamily: fonts.display,
                        fontWeight: 700,
                        fontSize: 74,
                        letterSpacing: '0.1em',
                        textTransform: 'uppercase',
                        lineHeight: 1.05,
                        whiteSpace: 'nowrap',
                    }}
                >
                    {event.title}
                </div>
                <div style={{ fontStyle: 'italic', fontSize: 30, color: 'rgba(245, 236, 217, 0.75)', marginTop: 8 }}>
                    {event.year} · cert {event.certificate}
                </div>
                <div style={{ fontFamily: fonts.display, fontStyle: 'italic', fontSize: 34, marginTop: 16 }}>
                    Live piano by <span style={{ fontWeight: 700, color: colors.marquee400 }}>{event.accompaniment}</span>
                </div>
            </div>

            <div style={{ position: 'absolute', top: 640, left: 1300 }}>
                <TicketCard film={event} width={750} notchColor={colors.plum800} />
            </div>


            <div style={{ position: 'absolute', bottom: 0, left: 0, right: 0 }}>
                <AwningBand height={28} offset={60} />
            </div>
        </AbsoluteFill>
    );
};
