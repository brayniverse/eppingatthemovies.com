import { staticFile } from 'remotion';
import { colors, fonts, posterGradient, shadows } from '../brand';
import { titleSize } from '../screening';
import type { Screening } from '../screening';

/**
 * Typographic film poster, ported from the landing page's `PosterPlaceholder`.
 */
export const BrandPoster: React.FC<{ film: Screening; width: number }> = ({ film, width }) => {
    const unit = width / 600;

    return (
        <div
            style={{
                position: 'relative',
                width,
                height: width * 1.5,
                borderRadius: 16 * unit,
                overflow: 'hidden',
                background: posterGradient,
                boxShadow: shadows.lg,
                color: colors.cream50,
            }}
        >
            <div
                style={{
                    position: 'absolute',
                    inset: 0,
                    backgroundImage: `url('${staticFile('images/texture-paper.svg')}')`,
                    backgroundSize: 400 * unit,
                    opacity: 0.18,
                    mixBlendMode: 'overlay',
                }}
            />
            <div
                style={{
                    position: 'absolute',
                    inset: 22 * unit,
                    border: `${1.5 * unit}px solid rgba(244, 184, 82, 0.28)`,
                    borderRadius: 8 * unit,
                }}
            />
            <div
                style={{
                    position: 'absolute',
                    top: 0,
                    left: 0,
                    right: 0,
                    padding: `${44 * unit}px ${48 * unit}px`,
                    display: 'flex',
                    justifyContent: 'space-between',
                    fontFamily: fonts.body,
                    fontSize: 20 * unit,
                    letterSpacing: '0.22em',
                    textTransform: 'uppercase',
                    color: 'rgba(255, 236, 200, 0.85)',
                    fontWeight: 600,
                }}
            >
                <span>Epping at the Movies</span>
                {film.certificate && <span>Cert {film.certificate}</span>}
            </div>
            <div
                style={{
                    position: 'absolute',
                    top: '36%',
                    left: '50%',
                    transform: 'translate(-50%, -50%)',
                    width: 170 * unit,
                    height: 170 * unit,
                    border: `${2.5 * unit}px solid rgba(244, 184, 82, 0.45)`,
                    borderRadius: '50%',
                    display: 'flex',
                    alignItems: 'center',
                    justifyContent: 'center',
                    fontFamily: fonts.marquee,
                    color: 'rgba(244, 184, 82, 0.9)',
                    fontSize: 40 * unit,
                    letterSpacing: '0.05em',
                }}
            >
                EATM
            </div>
            <div
                style={{
                    position: 'absolute',
                    inset: 'auto 0 0 0',
                    padding: `${80 * unit}px ${48 * unit}px ${56 * unit}px`,
                    background: 'linear-gradient(to top, rgba(0, 0, 0, 0.78), rgba(0, 0, 0, 0))',
                }}
            >
                <div
                    style={{
                        fontFamily: fonts.display,
                        fontWeight: 700,
                        fontSize: titleSize(film.title, { max: 76 * unit, width: 504 * unit, lines: 3, min: 40 * unit }),
                        lineHeight: 0.98,
                        letterSpacing: '-0.02em',
                    }}
                >
                    {film.title}
                </div>
                <div
                    style={{
                        fontFamily: fonts.display,
                        fontStyle: 'italic',
                        fontSize: 30 * unit,
                        color: 'rgba(253, 240, 216, 0.85)',
                        marginTop: 18 * unit,
                    }}
                >
                    {[film.director, film.year].filter(Boolean).join(' · ')}
                </div>
            </div>
        </div>
    );
};
