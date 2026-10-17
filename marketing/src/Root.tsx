import './fonts';
import { Composition, Folder, Still } from 'remotion';
import { ChristophersFeedVideo } from './ChristophersFeedVideo';
import { ChristophersPost } from './ChristophersPost';
import { ChristophersReel } from './ChristophersReel';
import { EventbriteBanner } from './EventbriteBanner';
import { PollFeed } from './polls/PollFeed';
import { PollResults } from './polls/PollResults';
import { polls } from './polls/polls';
import { PollStory } from './polls/PollStory';
import { ShareImage } from './ShareImage';
import { durationInFrames as generalDuration } from './the-general/beats';
import { GeneralBanner } from './the-general/GeneralBanner';
import { GeneralPost } from './the-general/GeneralPost';
import { GeneralPromo } from './the-general/GeneralPromo';

const video = { fps: 30, durationInFrames: 450 } as const;

export const Root: React.FC = () => {
    return (
        <>
            <Folder name="TheChristophers">
                <Composition
                    id="InstagramReel"
                    component={ChristophersReel}
                    width={1080}
                    height={1920}
                    {...video}
                    defaultProps={{ ctaHint: 'Link in bio' }}
                />
                <Still id="InstagramPost" component={ChristophersPost} width={1080} height={1350} />
                <Composition
                    id="FacebookReel"
                    component={ChristophersReel}
                    width={1080}
                    height={1920}
                    {...video}
                    defaultProps={{ ctaHint: 'Link in post' }}
                />
                <Composition
                    id="FacebookFeed"
                    component={ChristophersFeedVideo}
                    width={1080}
                    height={1350}
                    {...video}
                    defaultProps={{ ctaHint: 'Link in post' }}
                />
                <Still id="EventbriteBanner" component={EventbriteBanner} width={2160} height={1080} />
            </Folder>
            <Folder name="TheGeneral">
                <Composition
                    id="General-InstagramReel"
                    component={GeneralPromo}
                    width={1080}
                    height={1920}
                    fps={30}
                    durationInFrames={generalDuration}
                    defaultProps={{ layout: 'reel' as const, ctaHint: 'Link in bio' }}
                />
                <Still id="General-InstagramPost" component={GeneralPost} width={1080} height={1350} />
                <Composition
                    id="General-FacebookReel"
                    component={GeneralPromo}
                    width={1080}
                    height={1920}
                    fps={30}
                    durationInFrames={generalDuration}
                    defaultProps={{ layout: 'reel' as const, ctaHint: 'Link in post' }}
                />
                <Composition
                    id="General-FacebookFeed"
                    component={GeneralPromo}
                    width={1080}
                    height={1350}
                    fps={30}
                    durationInFrames={generalDuration}
                    defaultProps={{ layout: 'feed' as const, ctaHint: 'Link in post' }}
                />
                <Still id="General-EventbriteBanner" component={GeneralBanner} width={2160} height={1080} />
            </Folder>
            <Folder name="Website">
                <Still id="ShareImage" component={ShareImage} width={1200} height={630} />
            </Folder>
            <Folder name="Polls">
                {polls.map((poll) => (
                    <Folder key={poll.id} name={poll.id}>
                        <Still id={`Poll-${poll.id}-Story`} component={PollStory} width={1080} height={1920} defaultProps={{ pollId: poll.id }} />
                        <Still id={`Poll-${poll.id}-Feed`} component={PollFeed} width={1080} height={1350} defaultProps={{ pollId: poll.id }} />
                        <Still
                            id={`Poll-${poll.id}-Results`}
                            component={PollResults}
                            width={1080}
                            height={1350}
                            defaultProps={{ pollId: poll.id, results: null }}
                        />
                    </Folder>
                ))}
            </Folder>
        </>
    );
};
