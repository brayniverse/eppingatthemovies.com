import './fonts';
import { Composition, Folder, Still } from 'remotion';
import { EventbriteBanner } from './EventbriteBanner';
import { PollFeed } from './polls/PollFeed';
import { PollResults } from './polls/PollResults';
import { polls } from './polls/polls';
import { PollStory } from './polls/PollStory';
import { loadScreening, withScreening } from './screening';
import { ScreeningFeedVideo } from './ScreeningFeedVideo';
import { ScreeningPost } from './ScreeningPost';
import { ScreeningReel } from './ScreeningReel';
import { ShareImage } from './ShareImage';
import { durationInFrames as christophersDuration } from './the-christophers/beats';
import { Carousel, slideCount } from './the-christophers/Carousel';
import { TrailerReel } from './the-christophers/TrailerReel';
import { durationInFrames as generalDuration } from './the-general/beats';
import { GeneralBanner } from './the-general/GeneralBanner';
import { GeneralPost } from './the-general/GeneralPost';
import { GeneralPromo } from './the-general/GeneralPromo';

const video = { fps: 30, durationInFrames: 450 } as const;

const Reel = withScreening(ScreeningReel);
const Post = withScreening(ScreeningPost);
const FeedVideo = withScreening(ScreeningFeedVideo);
const Banner = withScreening(EventbriteBanner);

const GeneralPromoVideo = withScreening(GeneralPromo);
const GeneralPostStill = withScreening(GeneralPost);
const GeneralBannerStill = withScreening(GeneralBanner);

/**
 * Every screening gets the "Screening" set, fetched from the site by the `screening` prop
 * (an ID or slug, or empty for the next one). A film with its own treatment registers a set
 * here with the same five formats and maps its slug to the set's prefix in bespoke.json.
 */
export const Root: React.FC = () => {
    return (
        <>
            <Folder name="Screening">
                <Composition
                    id="Screening-InstagramReel"
                    component={Reel}
                    width={1080}
                    height={1920}
                    {...video}
                    defaultProps={{ screening: '', ctaHint: 'Link in bio' }}
                    calculateMetadata={loadScreening}
                />
                <Still
                    id="Screening-InstagramPost"
                    component={Post}
                    width={1080}
                    height={1350}
                    defaultProps={{ screening: '' }}
                    calculateMetadata={loadScreening}
                />
                <Composition
                    id="Screening-FacebookReel"
                    component={Reel}
                    width={1080}
                    height={1920}
                    {...video}
                    defaultProps={{ screening: '', ctaHint: 'Link in post' }}
                    calculateMetadata={loadScreening}
                />
                <Composition
                    id="Screening-FacebookFeed"
                    component={FeedVideo}
                    width={1080}
                    height={1350}
                    {...video}
                    defaultProps={{ screening: '', ctaHint: 'Link in post' }}
                    calculateMetadata={loadScreening}
                />
                <Still
                    id="Screening-EventbriteBanner"
                    component={Banner}
                    width={2160}
                    height={1080}
                    defaultProps={{ screening: '' }}
                    calculateMetadata={loadScreening}
                />
            </Folder>
            <Folder name="TheGeneral">
                <Composition
                    id="General-InstagramReel"
                    component={GeneralPromoVideo}
                    width={1080}
                    height={1920}
                    fps={30}
                    durationInFrames={generalDuration}
                    defaultProps={{ screening: 'the-general', layout: 'reel' as const, ctaHint: 'Link in bio' }}
                    calculateMetadata={loadScreening}
                />
                <Still
                    id="General-InstagramPost"
                    component={GeneralPostStill}
                    width={1080}
                    height={1350}
                    defaultProps={{ screening: 'the-general' }}
                    calculateMetadata={loadScreening}
                />
                <Composition
                    id="General-FacebookReel"
                    component={GeneralPromoVideo}
                    width={1080}
                    height={1920}
                    fps={30}
                    durationInFrames={generalDuration}
                    defaultProps={{ screening: 'the-general', layout: 'reel' as const, ctaHint: 'Link in post' }}
                    calculateMetadata={loadScreening}
                />
                <Composition
                    id="General-FacebookFeed"
                    component={GeneralPromoVideo}
                    width={1080}
                    height={1350}
                    fps={30}
                    durationInFrames={generalDuration}
                    defaultProps={{ screening: 'the-general', layout: 'feed' as const, ctaHint: 'Link in post' }}
                    calculateMetadata={loadScreening}
                />
                <Still
                    id="General-EventbriteBanner"
                    component={GeneralBannerStill}
                    width={2160}
                    height={1080}
                    defaultProps={{ screening: 'the-general' }}
                    calculateMetadata={loadScreening}
                />
            </Folder>
            <Folder name="TheChristophers">
                <Composition
                    id="Christophers-InstagramReel"
                    component={TrailerReel}
                    width={1080}
                    height={1920}
                    fps={30}
                    durationInFrames={christophersDuration}
                    defaultProps={{ ctaHint: 'Link in bio' }}
                />
                <Composition
                    id="Christophers-FacebookReel"
                    component={TrailerReel}
                    width={1080}
                    height={1920}
                    fps={30}
                    durationInFrames={christophersDuration}
                    defaultProps={{ ctaHint: 'Link in post' }}
                />
                {Array.from({ length: slideCount - 1 }, (_, i) => (
                    <Still
                        key={i}
                        id={`Christophers-Carousel-${i + 1}`}
                        component={Carousel}
                        width={1080}
                        height={1350}
                        defaultProps={{ slide: i + 1, ctaHint: '' }}
                    />
                ))}
                <Still
                    id={`Christophers-Carousel-${slideCount}-Instagram`}
                    component={Carousel}
                    width={1080}
                    height={1350}
                    defaultProps={{ slide: slideCount, ctaHint: 'Link in bio' }}
                />
                <Still
                    id={`Christophers-Carousel-${slideCount}-Facebook`}
                    component={Carousel}
                    width={1080}
                    height={1350}
                    defaultProps={{ slide: slideCount, ctaHint: 'Link in post' }}
                />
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
