---
globs:
  - resources/js/**
  - resources/css/**
  - resources/views/**
  - app/Http/Controllers/**
---

# Accessibility

Most of our audience are senior citizens. Public pages meet WCAG 2.2 AA plus the AAA criteria that matter most to older visitors. Admin and volunteer tools meet AA.

## Text and colour

- Body text is 18px (`1.125rem`) and nothing on a public page is smaller than 16px (`1rem`).
- Set font sizes in `rem`, never `px`, so they follow the visitor's browser setting.
- Every text colour reaches 7:1 contrast against its background. On cream, use `--ink-900`, `--ink-700`, `--ink-500` or `--plum-600`; never use `--ink-300` for text. On dark bands, use opaque `--cream-50`/`--cream-100` or `--marquee-500`, never translucent cream.
- Labels are sentence case. Don't use `text-transform: uppercase` or wide letter spacing.
- The public site is light-only.

## Interaction

- Click and tap targets are at least 44×44px.
- Links in text are underlined (the default for `.eatm-page a`). Only buttons, navigation and whole-card links remove the underline.
- Every focusable element shows the `:focus-visible` outline. Never set `outline: none` inline. Wrap dark sections in `.eatm-on-dark` so the outline turns gold.
- Every public layout has a "Skip to main content" link (`.eatm-skip-link`) to `<main id="main">`.
- Links open in the same tab. No `target="_blank"`, including Eventbrite and sponsor links.
- No carousels, autoplay or auto-advancing content, and no time limits. Keep `prefers-reduced-motion` respected.
- Don't use positive `tabIndex` values or `autoFocus`.

## Content

- Dates are written in full ("Friday 14 November"), times on the 12-hour clock ("7:30pm"). No relative dates.
- Every booking button says "Book tickets on Eventbrite" and is followed by `bookingNote()` from `resources/js/lib/screenings.ts`, which offers paying on the door. Sold-out screenings show text, not a disabled button.

## Forms

- Use `Field`, `ErrorSummary` and `fieldStyle` from `resources/js/components/public-form.tsx`.
- Every field has a visible label that says "(required)" or "(optional)". Placeholders are not labels.
- Forms use `noValidate`, so our error messages show instead of the browser's.
- Set the correct `autocomplete` and input `type`.

## Checks

- `tests/Browser/PublicAccessibilityTest.php` runs axe at every impact level on each public page. Add new public pages to it.
- ESLint applies `jsx-a11y`'s strict rules.
