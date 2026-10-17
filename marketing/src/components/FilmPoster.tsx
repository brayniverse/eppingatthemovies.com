import { Img, staticFile } from 'remotion';
import { colors, fonts, shadows } from '../brand';
import type { Screening } from '../screening';

/**
 * The official film poster as a 2:3 card. A brand band covers the poster's own
 * release strip ("In cinemas now…") with our screening details instead.
 */
export const FilmPoster: React.FC<{ film: Screening & { posterImage: string }; width: number; zoom?: number }> = ({ film, width, zoom = 1 }) => {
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
                src={staticFile(film.posterImage)}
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
