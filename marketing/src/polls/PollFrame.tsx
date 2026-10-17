import { AbsoluteFill, Img, staticFile } from 'remotion';
import { capsTracking, colors, fonts, shadows } from '../brand';
import { AwningBand } from '../components/AwningBand';
import { Backdrop } from '../components/Backdrop';
import { BulbRow } from '../components/BulbRow';
import { Wordmark } from '../components/Wordmark';
import { StillScreen } from '../the-general/StillScreen';
import type { Poll, PollImage } from './polls';

/**
 * The branded frame shared by every poll format: awning, bulbs, wordmark and a centred
 * column for the poll content between `top` and `bottom`.
 */
export const PollFrame: React.FC<{
    tall: boolean;
    top: number;
    bottom: number;
    gap: number;
    children: React.ReactNode;
}> = ({ tall, top, bottom, gap, children }) => {
    return (
        <AbsoluteFill style={{ fontFamily: fonts.body }}>
            <Backdrop />
            <div style={{ position: 'absolute', top: 0, left: 0, right: 0 }}>
                <AwningBand height={tall ? 56 : 40} />
            </div>
            <div style={{ position: 'absolute', top: tall ? 96 : 66, left: 0, right: 0 }}>
                <BulbRow count={15} size={tall ? 22 : 16} gap={tall ? 46 : 50} />
            </div>
            <div
                style={{
                    position: 'absolute',
                    top,
                    bottom,
                    left: 70,
                    right: 70,
                    display: 'flex',
                    flexDirection: 'column',
                    alignItems: 'center',
                    justifyContent: 'center',
                    gap,
                    textAlign: 'center',
                }}
            >
                {children}
            </div>
            {tall && (
                <div style={{ position: 'absolute', bottom: 92, left: 0, right: 0 }}>
                    <BulbRow count={15} size={22} gap={46} />
                </div>
            )}
            <div style={{ position: 'absolute', bottom: 0, left: 0, right: 0 }}>
                <AwningBand height={tall ? 56 : 28} offset={60} />
            </div>
        </AbsoluteFill>
    );
};

/** Wordmark with the poll's marquee eyebrow beneath. */
export const PollHeader: React.FC<{ poll: Poll; size: number }> = ({ poll, size }) => {
    return (
        <div style={{ display: 'flex', flexDirection: 'column', alignItems: 'center', gap: size * 0.4 }}>
            <Wordmark size={size} />
            <div
                style={{
                    fontWeight: 600,
                    fontSize: size * 0.62,
                    letterSpacing: capsTracking,
                    textTransform: 'uppercase',
                    color: colors.marquee500,
                }}
            >
                {poll.eyebrow}
            </div>
        </div>
    );
};

export const PollQuestion: React.FC<{ question: string; size: number }> = ({ question, size }) => {
    return (
        <div
            style={{
                fontFamily: fonts.display,
                fontStyle: 'italic',
                fontWeight: 700,
                fontSize: size,
                lineHeight: 1.12,
                letterSpacing: '-0.01em',
                color: colors.cream50,
                maxWidth: 900,
            }}
        >
            {question}
        </div>
    );
};

/** Share of a poster's height cropped from the bottom, which hides release-date strips and billing blocks. */
const posterFooterCrop = 0.12;

/** A poster or a framed film still to give the question context. */
export const PollPicture: React.FC<{ image: PollImage; height: number }> = ({ image, height }) => {
    if (image.kind === 'still') {
        return <StillScreen src={image.src} width={Math.round(height / 0.75)} />;
    }

    return (
        <div style={{ position: 'relative', height, width: height * (2 / 3), overflow: 'hidden', borderRadius: 10, boxShadow: shadows.lg }}>
            <Img
                src={staticFile(image.src)}
                style={{ position: 'absolute', top: 0, left: 0, width: '100%', height: `${100 / (1 - posterFooterCrop)}%`, objectFit: 'cover', objectPosition: 'center top' }}
            />
        </div>
    );
};
