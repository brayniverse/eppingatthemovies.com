/**
 * The 20 second (600 frame) running order. Each shot is [from, to) in frames.
 */
export const shots = [
    { id: 'presents', from: 0, to: 75 },
    { id: 'clip-locomotive', from: 75, to: 150 },
    { id: 'title', from: 150, to: 225 },
    { id: 'clip-a', from: 225, to: 285 },
    { id: 'clip-b', from: 285, to: 345 },
    { id: 'piano', from: 345, to: 420 },
    { id: 'clip-bridge', from: 420, to: 495 },
    { id: 'details', from: 495, to: 600 },
] as const;

export type ShotId = (typeof shots)[number]['id'];

export const durationInFrames = 600;

/** When the booking button appears around the screen. */
export const ctaIn = 505;
