import type { ShotId } from './beats';

/**
 * Clips cut from source/the-general-1926.mp4 (archive.org, 78:37) with the bundled ffmpeg.
 * `sourceAt` is the in-point in the full film, in seconds, for re-cutting.
 */
export const clips: Partial<Record<ShotId, { src: string; sourceAt: number; description: string }>> = {
    'clip-locomotive': { src: 'the-general/clips/locomotive.mp4', sourceAt: 3121, description: 'The General steams head-on through the forest' },
    'clip-a': { src: 'the-general/clips/coupling-rod.mp4', sourceAt: 673.5, description: 'Johnnie lifted on the coupling rod' },
    'clip-b': { src: 'the-general/clips/mortar.mp4', sourceAt: 1394, description: 'The mortar aimed down the track' },
    'clip-bridge': { src: 'the-general/clips/bridge.mp4', sourceAt: 4097.5, description: 'The Texas plunges through the Rock River bridge' },
};

export const stills = {
    locomotive: 'the-general/stills/locomotive.jpg',
    couplingRod: 'the-general/stills/coupling-rod.jpg',
} as const;
