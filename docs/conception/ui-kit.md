# UI Kit - Homepage

## Purpose

This UI Kit defines the reusable visual and interaction conventions for the **Blog des Lauréats** homepage. It preserves the project typography, spacing, layout, and component conventions documented in `tutoriels/design/parcours-utilisateur-prototypage/prototypage-ui-kit/decouvrir-ui-kit.md`, while applying the requested custom color palette.

## Color Tokens

| Role | Light Mode | Usage |
|---|---|---|
| Text | `#020c06` | Primary text and headings |
| Background | `#f4fdf8` | Page background |
| Primary | `#31de72` | Primary buttons, active states, key accents |
| Secondary | `#80ebe8` | Secondary badges and supporting surfaces |
| Accent | `#63d0e6` | Links, tags, focus details |

```css
:root {
  --text: #020c06;
  --background: #f4fdf8;
  --primary: #31de72;
  --secondary: #80ebe8;
  --accent: #63d0e6;

  --surface: #ffffff;
  --surface-elevated: #eaf8f0;
  --border: #c7ddd2;
  --muted: #52665a;
  --error: #ba1a1a;
  --on-primary: #020c06;
  --on-secondary: #020c06;
  --on-accent: #020c06;
  --on-error: #ffffff;
}

html.dark {
  --text: #effff5;
  --background: #07110b;
  --primary: #31de72;
  --secondary: #176e6b;
  --accent: #63d0e6;
  --surface: #0d1912;
  --surface-elevated: #12251a;
  --border: #294236;
  --muted: #adc1b4;
  --on-primary: #020c06;
  --on-secondary: #effff5;
  --on-accent: #020c06;
}
```

Do not use color as the only status indicator. Pair badges and states with text or an icon.

## Dark Mode

- Dark mode is activated by adding the `.dark` class to the root `<html>` element.
- The theme toggle is persisted with `localStorage` under `laureats-theme`.
- Dark mode retains the same primary, secondary, and accent colors while replacing surfaces, borders, text, and background with readable dark variants.
- Theme controls must include an accessible label and `aria-pressed` state.

## Typography

| Usage | Typeface | Size / Line Height | Weight |
|---|---|---|---|
| Display | Cormorant Garamond | `28/34` mobile, `36/42` desktop | 700 |
| Section heading | Cormorant Garamond | `22/28` | 600 |
| Card title | PT Sans | `15/20` | 700 |
| Body | PT Sans | `14/20` | 400 |
| Label | PT Sans | `13/18` | 700 |
| Small label | Spline Sans Mono | `11/16` | 500 |
| Metadata | Spline Sans Mono | `13/18` | 400 |

Load the fonts through Google Fonts:

- Cormorant Garamond
- PT Sans
- Spline Sans Mono

## Spacing and Layout

| Token | Value | Tailwind Equivalent |
|---|---:|---|
| `xs` | 4 px | `gap-1`, `p-1` |
| `sm` | 8 px | `gap-2`, `p-2` |
| `md` | 12 px | `gap-3`, `p-3` |
| `lg` | 16 px | `gap-4`, `p-4` |
| `xl` | 24 px | `gap-6`, `p-6` |
| `section` | 32 px | `gap-8`, `py-8` |

- Content container: `max-width: 1120px`
- Grid: 12 columns
- Horizontal gutter: `16px`
- Mobile article layout: 1 column
- Tablet article layout: 2 columns
- Desktop article layout: 3 columns

## Shape and Elevation

| Token | Value |
|---|---:|
| Small radius | `2px` |
| Default radius | `4px` |
| Medium radius | `6px` |
| Full radius | `9999px` |

The design uses no drop shadows. Elevation is represented by borders and distinct surfaces.

- Standard card: `1px` border, `4px` radius, white surface
- Elevated surface: `#eaf8f0` background
- Focus ring: `2px` solid `#63d0e6`

## Components

### Navbar

- Container: `flex`, wrapping, centered, `1120px` maximum width
- Header height: `72px` on desktop
- Desktop header groups are centered together within the container
- Brand and navigation are separate groups with `24px` separation
- Navigation links use `20px` internal spacing
- Header actions use `8px` spacing
- Brand: Cormorant Garamond heading with a primary accent mark
- Desktop: links and actions displayed horizontally
- Mobile: Preline Collapse button with `hs-collapse-toggle`, targeting `nav-collapse`
- Required accessibility attributes:
  - `data-hs-collapse="#nav-collapse"`
  - `aria-controls="nav-collapse"`
  - `aria-expanded="false"`

### Hero

- Mobile: one column
- Desktop: two columns
- Left: heading, supporting text, primary CTA, secondary CTA
- Right: compact visual representing the graduate community
- Section spacing: `32px` vertical, `16px` horizontal
- Primary CTA: primary background, dark text, `4px` radius

### Filter Bar

- Category buttons use pill-shaped borders
- The selected category uses the primary color
- Search input is full width on mobile and compact on desktop
- Filtering is immediate and does not require a page reload

### Article Card

- 1px border
- `4px` radius
- No shadow
- Category badge
- Title
- Short introduction
- Author avatar or monogram
- Publication date and reading time
- Primary card action opens the quick-read modal
- Author link opens the graduate/alumni profile

### Quick-Read Modal

- Use the Preline overlay pattern
- Include `role="dialog"` and `aria-modal="true"`
- Close with the close button or the `Esc` key
- Keep keyboard focus inside the modal while open

### Empty State

- Use an outlined neutral surface
- Include an icon or simple illustration
- Explain what happened
- Provide a **Reset filters** action

### Pagination

- Use compact numbered buttons
- Selected page uses the primary color
- Previous and next buttons remain keyboard accessible

### Footer

- Mobile: stacked link groups
- Desktop: four-column grid
- Bottom row: copyright and secondary links
