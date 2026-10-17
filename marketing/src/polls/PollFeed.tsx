import { capsTracking, colors, fonts, shadows } from '../brand';
import { PollFrame, PollHeader, PollPicture, PollQuestion } from './PollFrame';
import { findPoll } from './polls';

/**
 * 4:5 feed post: numbered options for people to vote on in the comments.
 */
export const PollFeed: React.FC<{ pollId: string }> = ({ pollId }) => {
    const poll = findPoll(pollId);
    const numbers = poll.options.map((_, i) => String(i + 1));
    const howToVote = `Comment ${numbers.slice(0, -1).join(', ')} or ${numbers[numbers.length - 1]} to vote`;

    return (
        <PollFrame tall={false} top={110} bottom={50} gap={poll.image ? 26 : 36}>
            <PollHeader poll={poll} size={36} />
            {poll.image && <PollPicture image={poll.image} height={190} />}
            <PollQuestion question={poll.question} size={poll.image ? 52 : 60} />
            <div style={{ display: 'flex', flexDirection: 'column', gap: 16, width: 780 }}>
                {poll.options.map((option, i) => (
                    <div
                        key={option}
                        style={{
                            display: 'flex',
                            alignItems: 'center',
                            gap: 24,
                            padding: '16px 28px 16px 18px',
                            borderRadius: 18,
                            background: colors.surface,
                            boxShadow: shadows.md,
                            textAlign: 'left',
                        }}
                    >
                        <span
                            style={{
                                width: 56,
                                height: 56,
                                flexShrink: 0,
                                borderRadius: '50%',
                                background: colors.marquee500,
                                color: colors.plum900,
                                display: 'grid',
                                placeItems: 'center',
                                fontFamily: fonts.marquee,
                                fontSize: 34,
                            }}
                        >
                            {i + 1}
                        </span>
                        <span style={{ fontWeight: 700, fontSize: 34, color: colors.ink900 }}>{option}</span>
                    </div>
                ))}
            </div>
            <div style={{ fontWeight: 600, fontSize: 24, letterSpacing: capsTracking, textTransform: 'uppercase', color: colors.marquee400 }}>
                {howToVote}
            </div>
        </PollFrame>
    );
};
