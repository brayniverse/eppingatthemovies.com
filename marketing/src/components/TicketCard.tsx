import { capsTracking, colors, fonts, shadows } from '../brand';
import type { Screening } from '../screening';
import { Icon  } from './Icon';
import type {IconName} from './Icon';

/**
 * Admission-ticket card in the style of the landing page's `.eatm-ticket-card` and `KeyFacts`.
 * `rowProgress` (0–1 per row) lets callers stagger the fact rows in.
 */
export const TicketCard: React.FC<{
    film: Screening;
    width: number;
    notchColor: string;
    rowProgress?: number[];
}> = ({ film, width, notchColor, rowProgress = [1, 1, 1] }) => {
    const unit = width / 900;
    const stubWidth = 230 * unit;
    const notch = 44 * unit;

    const rows: { icon: IconName; head: string; sub: string }[] = [
        { icon: 'calendar', head: film.dateLong, sub: `Doors ${film.doorsTime} · Film ${film.filmTime}` },
        { icon: 'mapPin', head: film.venue, sub: film.address ?? 'Epping' },
        { icon: 'ticket', head: film.price ? `${film.price} tickets` : 'Prices to follow', sub: film.priceNote },
    ];

    return (
        <div
            style={{
                position: 'relative',
                width,
                display: 'flex',
                background: colors.surface,
                borderRadius: 20 * unit,
                boxShadow: shadows.lg,
                color: colors.ink900,
            }}
        >
            <div
                style={{
                    width: stubWidth,
                    flexShrink: 0,
                    display: 'flex',
                    flexDirection: 'column',
                    alignItems: 'center',
                    justifyContent: 'center',
                    borderRight: `${3 * unit}px dashed ${colors.cream300}`,
                    padding: `${40 * unit}px 0`,
                }}
            >
                <span
                    style={{
                        fontFamily: fonts.body,
                        fontWeight: 700,
                        fontSize: 30 * unit,
                        letterSpacing: capsTracking,
                        textTransform: 'uppercase',
                        color: colors.plum600,
                    }}
                >
                    {film.dateShort.day}
                </span>
                <span style={{ fontFamily: fonts.marquee, fontSize: 150 * unit, lineHeight: 1, color: colors.plum700 }}>
                    {film.dateShort.num}
                </span>
                <span
                    style={{
                        fontFamily: fonts.body,
                        fontWeight: 700,
                        fontSize: 30 * unit,
                        letterSpacing: capsTracking,
                        textTransform: 'uppercase',
                        color: colors.plum600,
                    }}
                >
                    {film.dateShort.mon}
                </span>
            </div>

            <ul
                style={{
                    listStyle: 'none',
                    margin: 0,
                    padding: `${48 * unit}px ${48 * unit}px`,
                    display: 'grid',
                    gap: 34 * unit,
                    flex: 1,
                }}
            >
                {rows.map((row, i) => {
                    const progress = rowProgress[i] ?? 1;

                    return (
                        <li
                            key={row.icon}
                            style={{
                                display: 'flex',
                                gap: 26 * unit,
                                alignItems: 'center',
                                opacity: progress,
                                transform: `translateX(${(1 - progress) * 40 * unit}px)`,
                            }}
                        >
                            <span
                                style={{
                                    width: 80 * unit,
                                    height: 80 * unit,
                                    borderRadius: 999,
                                    background: colors.marquee100,
                                    display: 'grid',
                                    placeItems: 'center',
                                    flexShrink: 0,
                                }}
                            >
                                <Icon name={row.icon} size={38 * unit} color={colors.plum600} />
                            </span>
                            <div>
                                <div style={{ fontFamily: fonts.body, fontWeight: 700, fontSize: 40 * unit, lineHeight: 1.2 }}>
                                    {row.head}
                                </div>
                                <div style={{ fontFamily: fonts.body, fontSize: 31 * unit, color: colors.ink700, lineHeight: 1.3 }}>
                                    {row.sub}
                                </div>
                            </div>
                        </li>
                    );
                })}
            </ul>

            {[{ top: -notch / 2 }, { bottom: -notch / 2 }].map((position, i) => (
                <span
                    key={i}
                    style={{
                        position: 'absolute',
                        left: stubWidth - notch / 2,
                        width: notch,
                        height: notch,
                        borderRadius: '50%',
                        background: notchColor,
                        ...position,
                    }}
                />
            ))}
        </div>
    );
};
