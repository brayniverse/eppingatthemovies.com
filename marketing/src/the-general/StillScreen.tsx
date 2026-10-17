import { Img, staticFile } from 'remotion';
import { FilmTreatment } from '../components/FilmTreatment';
import { ScreenFrame } from './ScreenFrame';

/**
 * A film still in the framed screen, with the old-film treatment, for the static formats.
 */
export const StillScreen: React.FC<{ src: string; width: number; children?: React.ReactNode }> = ({ src, width, children }) => {
    return (
        <ScreenFrame width={width}>
            <FilmTreatment strength={0.8}>
                <Img src={staticFile(src)} style={{ width: '100%', height: '100%', objectFit: 'cover' }} />
            </FilmTreatment>
            {children}
        </ScreenFrame>
    );
};
