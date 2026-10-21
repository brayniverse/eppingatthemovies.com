export const fps = 30;

/**
 * Clips cut from source/the-christophers-trailer.mp4 (2:10) with the bundled ffmpeg, at 1280px wide.
 * Their audio is the dialogue alone: Demucs's (htdemucs, two-stem) vocals stem of the trailer, kept
 * in source/the-christophers-stems/ alongside the music it removed.
 * Times are in the full trailer, in seconds, for re-cutting: each clip's audio runs from
 * `sourceFrom` to `sourceTo`, and its picture is hidden behind our title until `pictureAt`,
 * which sits a frame or so after the trailer's own cut so nothing before it shows.
 * `audioFrom`, when set, is where the clip's audio starts instead of `sourceFrom`: it slides a
 * line under the title ahead of its picture, which only works where no one is seen speaking.
 * `pictureTo`, when set, is where the picture ends before `sourceTo`, a frame or so before the
 * trailer cuts away: whatever follows comes in there, and the audio runs on underneath it.
 * `lead` is how long the title holds, with only the projector running, before the clip's audio starts.
 */
export const clips = [
    {
        id: 'pub',
        src: 'the-christophers/clips/pub.mp4',
        sourceFrom: 5,
        pictureAt: 6.65,
        sourceTo: 13.5,
        lead: 1,
        description: 'The pub conversation, its first 1.6s under the NEON logo',
    },
    {
        id: 'stairs',
        src: 'the-christophers/clips/stairs.mp4',
        sourceFrom: 20.1,
        audioFrom: 21,
        pictureAt: 21.06,
        sourceTo: 24,
        lead: 1.6,
        description: 'Michaela Coel in the house, up to the framed newspaper, under "Everybody knows what…" a second early',
    },
    {
        id: 'title-and-joke',
        src: 'the-christophers/clips/title-and-joke.mp4',
        sourceFrom: 117.9,
        pictureAt: 118.9,
        pictureTo: 128.2,
        sourceTo: 128.45,
        lead: 1.7,
        description: "The trailer's title card, then Ian McKellen's joke on the stairs, its last word over our details",
    },
] as const;

export type ClipId = (typeof clips)[number]['id'];

const toFrames = (seconds: number): number => Math.round(seconds * fps);

type Shot = { clip: (typeof clips)[number]; titleFrom: number; clipFrom: number; pictureFrom: number; pictureTo: number; clipTo: number };

/**
 * When each clip's title, audio and picture start, and when its picture and audio end, in frames.
 */
export const shots = clips.reduce<Shot[]>((timeline, clip) => {
    const titleFrom = timeline.at(-1)?.pictureTo ?? 0;
    const clipFrom = titleFrom + toFrames(clip.lead);
    const at = (seconds: number): number => clipFrom + toFrames(seconds - clip.sourceFrom);

    return [
        ...timeline,
        {
            clip,
            titleFrom,
            clipFrom,
            pictureFrom: at(clip.pictureAt),
            pictureTo: at('pictureTo' in clip ? clip.pictureTo : clip.sourceTo),
            clipTo: at(clip.sourceTo),
        },
    ];
}, []);

/**
 * The first post's ending follows the last clip's picture: the footage fades away, the poster
 * and ticket come in, then the booking button, held for 4 seconds as in that post.
 */
export const detailsFrom = shots[shots.length - 1].pictureTo;

export const posterIn = detailsFrom + 6;

export const ticketIn = detailsFrom + 26;

export const ctaIn = detailsFrom + 90;

export const durationInFrames = ctaIn + toFrames(4);
