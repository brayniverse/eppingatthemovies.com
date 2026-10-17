import { interpolate, spring } from 'remotion';
import { easeOut } from './brand';

/** Eased 0→1 progress between two frames, held at either end. */
export const fade = (frame: number, from: number, to: number): number =>
    interpolate(frame, [from, to], [0, 1], { extrapolateLeft: 'clamp', extrapolateRight: 'clamp', easing: easeOut });

/** Spring progress that starts at `start`. */
export const springAt = (frame: number, fps: number, start: number, damping = 14): number =>
    spring({ frame: frame - start, fps, config: { damping, mass: 0.8 } });

/** The marquee button's pulsing glow once the call to action is on screen. */
export const ctaGlow = (frame: number, ctaIn: number): number =>
    frame >= ctaIn ? 0.65 + 0.35 * Math.sin((frame - ctaIn) / 7) : 0;
