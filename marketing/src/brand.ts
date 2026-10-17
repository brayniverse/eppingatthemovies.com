import { Easing } from 'remotion';

/**
 * Brand tokens mirrored from the `.eatm-page` scope in resources/css/app.css.
 */
export const colors = {
    plum900: '#1a0a16',
    plum800: '#2d1023',
    plum700: '#4a1838',
    plum600: '#6b2450',
    plum500: '#8a3a6b',
    plum200: '#e9d4df',
    plum100: '#f6ebf1',

    marquee600: '#e8a23a',
    marquee500: '#f4b852',
    marquee400: '#f7c978',
    marquee100: '#fdf0d8',

    cream50: '#fbf6ec',
    cream100: '#f5ecd9',
    cream200: '#ebdfc4',
    cream300: '#d8c7a3',

    ink900: '#1c1510',
    ink700: '#3a3029',
    ink500: '#6b5f54',
    ink300: '#9a8e82',

    ticketRed: '#b43a2e',
    surface: '#fffaf0',
} as const;

export const fonts = {
    display: "'Libre Baskerville', Georgia, serif",
    /** @remotion/google-fonts registers Source Sans 3 under this family name. */
    body: "'Source Sans Three', system-ui, sans-serif",
    marquee: "'Chewy', 'Libre Baskerville', serif",
} as const;

export const shadows = {
    md: '0 8px 20px rgba(28, 21, 16, 0.16), 0 4px 8px rgba(28, 21, 16, 0.1)',
    lg: '0 24px 56px rgba(0, 0, 0, 0.35), 0 12px 20px rgba(0, 0, 0, 0.2)',
} as const;

export const posterGradient = 'linear-gradient(155deg, #0f0a1a 0%, #2c1832 35%, #4a1838 65%, #8a3a6b 100%)';

/** The site's `--ease-out-custom` curve. */
export const easeOut = Easing.bezier(0.2, 0.7, 0.2, 1);

export const capsTracking = '0.14em';
