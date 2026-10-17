import { AbsoluteFill } from 'remotion';
import { fonts } from './brand';
import { AwningBand } from './components/AwningBand';
import { Backdrop } from './components/Backdrop';
import { BulbRow } from './components/BulbRow';
import { Wordmark } from './components/Wordmark';

/**
 * 1200×630 link preview for pages without an image of their own. Copied to the site's public/images/share.png.
 */
export const ShareImage: React.FC = () => {
    return (
        <AbsoluteFill style={{ fontFamily: fonts.body }}>
            <Backdrop />

            <div style={{ position: 'absolute', top: 0, left: 0, right: 0 }}>
                <AwningBand height={36} />
            </div>
            <div style={{ position: 'absolute', top: 58, left: 0, right: 0 }}>
                <BulbRow count={16} size={12} gap={60} />
            </div>

            <AbsoluteFill style={{ alignItems: 'center', justifyContent: 'center', gap: 36, paddingTop: 30 }}>
                <Wordmark size={72} />
                <div style={{ fontFamily: fonts.display, fontStyle: 'italic', fontSize: 40, color: 'rgba(245, 236, 217, 0.85)' }}>
                    Community cinema at Epping Town Hall
                </div>
            </AbsoluteFill>

            <div style={{ position: 'absolute', bottom: 0, left: 0, right: 0 }}>
                <AwningBand height={22} offset={60} />
            </div>
        </AbsoluteFill>
    );
};
