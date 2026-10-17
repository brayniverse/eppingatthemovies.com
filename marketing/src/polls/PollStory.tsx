import { capsTracking, colors } from '../brand';
import { PollFrame, PollHeader, PollPicture, PollQuestion } from './PollFrame';
import { findPoll } from './polls';

/**
 * 9:16 Story background. The empty gold-ruled panel is where the native poll or slider
 * sticker goes once the image is in Instagram or Facebook.
 */
export const PollStory: React.FC<{ pollId: string }> = ({ pollId }) => {
    const poll = findPoll(pollId);
    const panelHeight = poll.image ? 420 : poll.sticker === 'slider' ? 380 : 540;

    return (
        <PollFrame tall top={230} bottom={360} gap={poll.image ? 40 : 56}>
            <PollHeader poll={poll} size={46} />
            {poll.image && <PollPicture image={poll.image} height={300} />}
            <PollQuestion question={poll.question} size={poll.image ? 64 : 80} />
            <div
                style={{
                    width: 880,
                    height: panelHeight,
                    flexShrink: 0,
                    borderRadius: 28,
                    background: `radial-gradient(ellipse at center, ${colors.plum700} 0%, ${colors.plum900} 85%)`,
                    boxShadow: `inset 0 0 0 3px ${colors.marquee500}, inset 0 0 0 12px ${colors.plum900}, inset 0 0 0 13.5px rgba(244, 184, 82, 0.45), 0 0 60px rgba(244, 184, 82, 0.15)`,
                }}
            />
            <div
                style={{
                    fontWeight: 600,
                    fontSize: 26,
                    letterSpacing: capsTracking,
                    textTransform: 'uppercase',
                    color: colors.marquee400,
                }}
            >
                {poll.sticker === 'slider' ? 'Slide to rate' : 'Tap to vote'}
            </div>
        </PollFrame>
    );
};
