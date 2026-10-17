import { Img } from 'remotion';
import { colors, fonts, shadows } from '../brand';
import type { Screening } from '../screening';
import { largePoster } from '../screening';
import { BrandPoster } from './BrandPoster';

/**
 * The official film poster as a 2:3 card. A brand band covers the poster's own
 * release strip ("In cinemas now…") with our screening details instead. Films without a
 * poster get the typographic brand poster.
 */
export const FilmPoster: React.FC<{ film: Screening; width: number; zoom?: number }> = ({ film, width, zoom = 1 }) => {
    if (!film.posterUrl) {
        return <BrandPoster film={film} width={width} />;
    }

    const unit = width / 600;

    return (
        <div
            style={{
                position: 'relative',
                width,
                height: width * 1.5,
                borderRadius: 16 * unit,
                overflow: 'hidden',
                background: colors.plum900,
                boxShadow: shadows.lg,
            }}
        >
            <Img
                src={largePoster(film.posterUrl)}
                style={{
                    width: '100%',
                    height: '100%',
                    objectFit: 'cover',
                    objectPosition: 'center top',
                    transform: `scale(${zoom})`,
                    transformOrigin: 'center 30%',
                    display: 'block',
                }}
            />
            <div
                style={{
                    position: 'absolute',
                    inset: 'auto 0 0 0',
                    height: '10.5%',
                    background: colors.plum900,
                    borderTop: `${3 * unit}px solid ${colors.marquee500}`,
                    display: 'flex',
                    alignItems: 'center',
                    justifyContent: 'center',
                    fontFamily: fonts.body,
                    fontWeight: 700,
                    fontSize: 27 * unit,
                    letterSpacing: '0.12em',
                    textTransform: 'uppercase',
                    color: colors.cream50,
                    whiteSpace: 'nowrap',
                }}
            >
                <span style={{ color: colors.marquee500 }}>EATM</span>
                <span style={{ margin: `0 ${14 * unit}px`, opacity: 0.5 }}>·</span>
                {film.dateShort.day} {film.dateShort.num} {film.dateShort.mon}
                <span style={{ margin: `0 ${14 * unit}px`, opacity: 0.5 }}>·</span>
                {film.filmTime}
            </div>
        </div>
    );
};
