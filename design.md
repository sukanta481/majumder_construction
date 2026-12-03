# Design

Solid, honest, architectural. Square edges like the logo. No gradients or shadows, except the sky inside a drawing. Real photos only.

## Colours
| Token | Hex | Use |
|---|---|---|
| `--orange` | `#CD4B03` | Buttons (white text), progress, ongoing tag |
| `--orange-deep` | `#A83C02` | Links, hover, small orange text |
| `--orange-light` | `#F27A35` | Only on charcoal |
| `--ink` | `#0B0B0B` | Headings, text |
| `--charcoal` | `#1C1A18` | Footer |
| `--stone` | `#5A5550` | Secondary text |
| `--concrete` | `#F5F3F0` | Alternate sections |
| `--white` | `#FFFFFF` | Main background |
| `--green` | `#2E6B45` | Completed tag |
| `--blue` | `#2B5C86` | Upcoming tag |

Never put `--orange` small text on `--concrete` (4.12:1 fails AA). Status always has a word, not only colour.

## Fonts (self-hosted, `font-display: swap`)
PT Serif 700 for headings. Hind Siliguri 400/500/600 for text.

| Style | Mobile | Desktop |
|---|---|---|
| Hero | 34px | 60px |
| Section | 26px | 38px |
| Card title | 20px | 22px |
| Body | 16px | 17px |
| Button | 16px | 16px |

## Layout
Mobile first. Breakpoints 768, 1024, 1440. Max width 1200px. Spacing in steps of 8px. Tap targets 44px or more.

## Signature: the building drawing
`private/lib/building.php` draws a building at stage 0 to 5: outline, foundation, concrete frame, brick walls, finishing, done. Used until real photos arrive, always captioned "Illustration, not the actual building". A five-part stage bar with text and an update date goes with it. The hero is the same building at dusk.

## Components
Top strip, sticky header with phone, lead project in a wide card, other projects in two columns, dark five-stage section, about facts table, orange contact section. Below 768px the menu is a hamburger in a sticky header. Mobile: fixed Call and Enquire bar (WhatsApp once confirmed). Line icons only.

## Motion
150 to 300ms, opacity and transform only. Respect `prefers-reduced-motion`.

## Logo
Until a vector arrives, use a small WebP/PNG. Needed: vector SVG, full icon, transparent emblem, light version for the dark footer.
