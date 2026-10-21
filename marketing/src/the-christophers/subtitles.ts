import type { ClipId } from './beats';

/**
 * What's said in each clip, transcribed with Whisper (large-v3) from the clips' dialogue audio.
 * `from` and `to` are seconds into the clip file, not the trailer.
 */
export const subtitles: Record<ClipId, { from: number; to: number; text: string }[]> = {
    pub: [
        { from: 0.98, to: 2.95, text: 'You said this was a restoration job,' },
        { from: 3.22, to: 4.82, text: "it's a forgery job." },
        { from: 5.02, to: 6.56, text: 'We know why you hate him.' },
        { from: 7.1, to: 8.3, text: 'Think of this as a win.' },
    ],
    stairs: [
        { from: 0, to: 2.5, text: 'Everybody knows what one original Julian Sklar' },
        { from: 2.56, to: 3.62, text: 'from that period is worth.' },
    ],
    'title-and-joke': [
        { from: 2.44, to: 4.4, text: 'You know, I was once in a throuple' },
        { from: 4.48, to: 7.24, text: 'back when it was merely called infidelity.' },
        { from: 7.9, to: 8.5, text: 'No, that…' },
        { from: 9.79, to: 10.51, text: 'Never mind.' },
    ],
};
