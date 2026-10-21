import { random, staticFile } from 'remotion';

/** The teal wall behind the painting on the film's poster. */
export const posterTeal = '#2a9fa4';

/**
 * The poster's painted portrait as a CSS background, scaled so the painting spans the frame's width.
 * `top` is how far down the 2068px-tall poster the frame's top edge sits.
 */
export const posterPainting = (top: number): React.CSSProperties => ({
    backgroundImage: `url(${staticFile('images/the-christophers-poster.jpg')})`,
    backgroundSize: '1400px auto',
    backgroundPosition: `-160px -${top}px`,
});

/**
 * Smooth seeded noise between 0 and 1, varying over roughly `wavelength` pixels.
 */
const smoothNoise = (seed: string, x: number, wavelength: number): number => {
    const knot = Math.floor(x / wavelength);
    const t = (1 - Math.cos(((x / wavelength) % 1) * Math.PI)) / 2;

    return random(`${seed}-${knot}`) * (1 - t) + random(`${seed}-${knot + 1}`) * t;
};

/**
 * A rectangle whose top and bottom edges are rough brushstrokes up to `depth` pixels deep,
 * as an SVG path: long sweeps of the brush, its bristles, and a few dry flecks.
 * Seeded, so every frame draws the same edge.
 */
const brushedRect = (width: number, height: number, depth: number, seed: string): string => {
    const step = 5;
    const xs = Array.from({ length: Math.ceil(width / step) + 1 }, (_, i) => Math.min(i * step, width));
    const bite = (edge: string, x: number): number =>
        depth *
        (0.6 * smoothNoise(`${seed}-${edge}-sweep`, x, 140) +
            0.28 * smoothNoise(`${seed}-${edge}-bristle`, x, 22) +
            0.12 * random(`${seed}-${edge}-fleck-${x}`));
    const top = xs.map((x) => `${x},${bite('top', x).toFixed(1)}`);
    const bottom = xs.reverse().map((x) => `${x},${(height - bite('bottom', x)).toFixed(1)}`);

    return `M${top.join(' L')} L${bottom.join(' L')} Z`;
};

/** Mask an element to a brushed rectangle of its own size. */
const brushedMask = (width: number, height: number, depth: number, seed: string): React.CSSProperties => {
    const svg = `<svg xmlns='http://www.w3.org/2000/svg' width='${width}' height='${height}'><path d='${brushedRect(width, height, depth, seed)}'/></svg>`;
    const url = `url("data:image/svg+xml,${encodeURIComponent(svg)}")`;

    return { WebkitMaskImage: url, maskImage: url, WebkitMaskSize: '100% 100%', maskSize: '100% 100%' };
};

/**
 * Full-width footage painted onto the frame: brushed edges, with a stroke of the poster's teal
 * showing beyond them, top and bottom.
 */
export const PaintedCanvas: React.FC<{ width: number; height: number; children: React.ReactNode }> = ({ width, height, children }) => {
    const layer = (bleed: number): React.CSSProperties => ({ position: 'absolute', left: 0, top: -bleed, width, height: height + 2 * bleed });

    return (
        <div style={{ position: 'relative', width, height }}>
            <div style={{ ...layer(34), background: posterTeal, ...brushedMask(width, height + 68, 26, 'teal') }} />
            <div style={{ ...layer(0), overflow: 'hidden', background: '#000', ...brushedMask(width, height, 12, 'footage') }}>{children}</div>
        </div>
    );
};
