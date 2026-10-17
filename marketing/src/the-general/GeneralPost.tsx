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
 * 4:5 feed still: the locomotive on screen with the title as a lower third, and the ticket below.
 */
export const GeneralPost: React.FC = () => {
    const event = useScreening();
    return (
        <AbsoluteFill style={{ fontFamily: fonts.body }}>
            <Backdrop />
            <div style={{ position: 'absolute', top: 0, left: 0, right: 0 }}>
                <AwningBand height={40} />
            </div>
            <div style={{ position: 'absolute', top: 66, left: 0, right: 0 }}>
                <BulbRow count={15} size={16} gap={50} />
            </div>
            <div style={{ position: 'absolute', top: 106, left: 0, right: 0, display: 'flex', justifyContent: 'center' }}>
                <Wordmark size={38} />
            </div>

            <div style={{ position: 'absolute', top: 210, left: 60 }}>
                <StillScreen src={stills.locomotive} width={960}>
                    <div
                        style={{
                            position: 'absolute',
                            inset: 'auto 0 0 0',
                            padding: '120px 40px 34px',
                            background: 'linear-gradient(to top, rgba(10, 8, 7, 0.92) 30%, rgba(10, 8, 7, 0))',
                            textAlign: 'center',
                            color: '#f3ead6',
                        }}
                    >
                        <div style={{ fontWeight: 600, fontSize: 22, letterSpacing: capsTracking, textTransform: 'uppercase', color: colors.marquee500 }}>
                            A New Year's Screening
                        </div>
                        <div style={{ fontFamily: fonts.display, fontStyle: 'italic', fontSize: 30, marginTop: 10 }}>
                            {event.cast[0]} in
                        </div>
                        <div
                            style={{
                                fontFamily: fonts.display,
                                fontWeight: 700,
                                fontSize: 76,
                                letterSpacing: '0.12em',
                                textTransform: 'uppercase',
                                lineHeight: 1.05,
                            }}
                        >
                            {event.title}
                        </div>
                        <div style={{ fontFamily: fonts.display, fontStyle: 'italic', fontSize: 30, marginTop: 6 }}>
                            {event.year} · with live piano by{' '}
                            <span style={{ fontWeight: 700, color: colors.marquee400 }}>{event.accompaniment}</span>
                        </div>
                    </div>
                </StillScreen>
            </div>

            <div style={{ position: 'absolute', top: 948, left: 180 }}>
                <TicketCard film={event} width={720} notchColor={colors.plum800} />
            </div>


            <div style={{ position: 'absolute', bottom: 0, left: 0, right: 0 }}>
                <AwningBand height={28} offset={60} />
            </div>
        </AbsoluteFill>
    );
};
