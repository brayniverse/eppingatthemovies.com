import { capsTracking, colors, fonts } from '../brand';
import { PollFrame, PollHeader, PollQuestion } from './PollFrame';
import { findPoll } from './polls';

export type PollResultsProps = {
    pollId: string;
    /** Overrides the counts in polls.ts, e.g. to preview with --props. */
    results?: number[] | null;
};

/**
 * 4:5 results post. Until the poll has results, the figures render as [bracketed] placeholders.
 */
export const PollResults: React.FC<PollResultsProps> = ({ pollId, results: override }) => {
    const poll = findPoll(pollId);
    const results = override ?? poll.results;
    const total = results ? results.reduce((sum, n) => sum + n, 0) : 0;
    const shares = poll.options.map((_, i) => (results && total > 0 ? (results[i] ?? 0) / total : 0));
    const winner = results && total > 0 ? shares.indexOf(Math.max(...shares)) : -1;

    return (
        <PollFrame tall={false} top={110} bottom={50} gap={40}>
            <PollHeader poll={{ ...poll, eyebrow: 'The results are in' }} size={36} />
            <PollQuestion question={poll.question} size={58} />
            <div style={{ display: 'flex', flexDirection: 'column', gap: 30, width: 820, textAlign: 'left' }}>
                {poll.options.map((option, i) => {
                    const isWinner = i === winner;

                    return (
                        <div key={option}>
                            <div style={{ display: 'flex', alignItems: 'baseline', gap: 16, marginBottom: 10 }}>
                                <span style={{ fontWeight: 700, fontSize: 32, color: colors.cream50 }}>{option}</span>
                                {isWinner && (
                                    <span
                                        style={{
                                            fontWeight: 700,
                                            fontSize: 18,
                                            letterSpacing: '0.08em',
                                            textTransform: 'uppercase',
                                            color: colors.plum900,
                                            background: colors.marquee500,
                                            padding: '5px 14px',
                                            borderRadius: 999,
                                            transform: 'translateY(-4px)',
                                        }}
                                    >
                                        Winner
                                    </span>
                                )}
                                <span
                                    style={{
                                        marginLeft: 'auto',
                                        fontFamily: fonts.marquee,
                                        fontSize: 40,
                                        color: isWinner ? colors.marquee500 : colors.cream200,
                                    }}
                                >
                                    {results ? `${Math.round(shares[i] * 100)}%` : '[00%]'}
                                </span>
                            </div>
                            <div style={{ height: 26, borderRadius: 999, background: 'rgba(251, 246, 236, 0.1)', overflow: 'hidden' }}>
                                <div
                                    style={{
                                        width: `${shares[i] * 100}%`,
                                        height: '100%',
                                        borderRadius: 999,
                                        background: isWinner ? colors.marquee500 : colors.marquee600,
                                        opacity: isWinner ? 1 : 0.7,
                                        boxShadow: isWinner ? '0 0 24px rgba(244, 184, 82, 0.6)' : 'none',
                                    }}
                                />
                            </div>
                        </div>
                    );
                })}
            </div>
            <div style={{ display: 'flex', flexDirection: 'column', alignItems: 'center', gap: 8 }}>
                <div style={{ fontFamily: fonts.display, fontStyle: 'italic', fontSize: 40, color: colors.cream50 }}>Thanks for voting!</div>
                <div style={{ fontWeight: 600, fontSize: 22, letterSpacing: capsTracking, textTransform: 'uppercase', color: colors.marquee400 }}>
                    {results ? `${total} votes` : '[000] votes'}
                </div>
            </div>
        </PollFrame>
    );
};
