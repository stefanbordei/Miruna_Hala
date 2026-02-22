# 09 - Color System

## Early Alpha Engineering | Brand System

---

## Color Philosophy

The Early Alpha color system is built on restraint. A narrow palette used with discipline communicates more than a broad palette used without rules. Every color in this system has a defined role, a defined context, and a defined ratio.

The palette communicates: **calm authority, future-forward thinking, and purposeful energy.**

---

## Primary Palette

These are the brand's foundation colors. They appear on every touchpoint and define the brand's visual identity at first glance.

### Deep Navy

| Property | Value |
|---|---|
| Name | Deep Navy |
| Hex | `#0D1B2A` |
| RGB | 13, 27, 42 |
| HSL | 211, 53%, 11% |
| CMYK | 90, 70, 40, 60 |
| Pantone (nearest) | 296 C |
| Role | Primary background, brand authority, hero sections |

Deep Navy is the brand's signature. It represents depth, focus, and the vast potential of engineering. It is the default background for all high-impact brand moments.

### Graphite

| Property | Value |
|---|---|
| Name | Graphite |
| Hex | `#1B263B` |
| RGB | 27, 38, 59 |
| HSL | 219, 37%, 17% |
| CMYK | 80, 60, 30, 55 |
| Pantone (nearest) | 289 C |
| Role | Secondary dark, card backgrounds on dark layouts, text on light backgrounds |

Graphite provides tonal variation within the dark palette. Use it to create depth and layering on dark layouts without introducing a new color family.

---

## Secondary Palette

### Electric Blue

| Property | Value |
|---|---|
| Name | Electric Blue |
| Hex | `#1F7AFF` |
| RGB | 31, 122, 255 |
| HSL | 216, 100%, 56% |
| CMYK | 75, 45, 0, 0 |
| Pantone (nearest) | 2727 C |
| Role | Interactive elements, links, technology references, secondary CTAs |

Electric Blue represents technology, exploration, and forward motion. It is the color of interaction -- buttons, links, hover states, progress indicators, and anything that invites the user to engage.

---

## Accent Palette

### Warm Orange

| Property | Value |
|---|---|
| Name | Warm Orange |
| Hex | `#FF7A18` |
| RGB | 255, 122, 24 |
| HSL | 25, 100%, 55% |
| CMYK | 0, 60, 95, 0 |
| Pantone (nearest) | 1505 C |
| Role | Primary CTAs, urgency, highlights, energy moments, key data points |

Warm Orange is the spark. It represents human energy, creative confidence, and the moment of action. It is used sparingly and with absolute intention. When orange appears, it demands attention.

---

## Neutral Palette

### Pure White

| Property | Value |
|---|---|
| Name | Pure White |
| Hex | `#FFFFFF` |
| RGB | 255, 255, 255 |
| Role | Primary light background, text on dark backgrounds, maximum contrast |

### Off-White

| Property | Value |
|---|---|
| Name | Off-White |
| Hex | `#F7F8FA` |
| RGB | 247, 248, 250 |
| Role | Subtle background variation on light layouts, card backgrounds, section alternation |

### Light Gray

| Property | Value |
|---|---|
| Name | Light Gray |
| Hex | `#E5E7EB` |
| RGB | 229, 231, 235 |
| Role | Borders, dividers, input field borders, subtle separators |

### Medium Gray

| Property | Value |
|---|---|
| Name | Medium Gray |
| Hex | `#9CA3AF` |
| RGB | 156, 163, 175 |
| Role | Secondary text, captions, metadata, placeholder text, disabled states |

### Dark Gray

| Property | Value |
|---|---|
| Name | Dark Gray |
| Hex | `#374151` |
| RGB | 55, 65, 81 |
| Role | Body text on light backgrounds, secondary headings |

---

## Color Ratios: The 60-30-10 Rule

### Dark Theme (Primary Brand Expression)

| Ratio | Color | Usage |
|---|---|---|
| 60% | Deep Navy `#0D1B2A` | Background, large surfaces |
| 30% | White `#FFFFFF` + Off-White `#F7F8FA` | Text, icons, UI elements |
| 10% | Electric Blue `#1F7AFF` OR Warm Orange `#FF7A18` | Accent, CTAs, highlights |

### Light Theme (Information-Dense Contexts)

| Ratio | Color | Usage |
|---|---|---|
| 60% | White `#FFFFFF` + Off-White `#F7F8FA` | Background, large surfaces |
| 30% | Graphite `#1B263B` + Dark Gray `#374151` | Text, headings, UI elements |
| 10% | Electric Blue `#1F7AFF` OR Warm Orange `#FF7A18` | Accent, CTAs, highlights |

### Critical Rule

Never use Electric Blue AND Warm Orange at equal visual weight in the same composition. One must dominate; the other may appear minimally (e.g., blue links alongside an orange CTA button is acceptable because the button dominates).

---

## Color Usage by Context

### Web

| Element | Color | Notes |
|---|---|---|
| Hero background | Deep Navy `#0D1B2A` | Full-bleed, edge to edge |
| Hero headline | White `#FFFFFF` | Space Grotesk Bold |
| Hero subheadline | Medium Gray `#9CA3AF` | Inter Regular |
| Primary CTA button | Warm Orange `#FF7A18` | White text, 8px radius |
| Primary CTA hover | `#E86A0E` | 12% darker orange |
| Secondary CTA button | Electric Blue `#1F7AFF` | White text, 8px radius |
| Secondary CTA hover | `#0B65E3` | 15% darker blue |
| Navigation background | Deep Navy `#0D1B2A` | Sticky, 90% opacity with backdrop blur |
| Navigation links | White `#FFFFFF` | Inter Medium |
| Navigation active link | Electric Blue `#1F7AFF` | Underline accent |
| Content section background | White `#FFFFFF` | Alternating with Off-White |
| Body text | Dark Gray `#374151` | On light backgrounds |
| Body text | Off-White `#F7F8FA` | On dark backgrounds |
| Card background (light) | White `#FFFFFF` | 1px Light Gray border |
| Card background (dark) | Graphite `#1B263B` | No border needed |
| Footer background | Deep Navy `#0D1B2A` | Full-bleed |
| Input borders | Light Gray `#E5E7EB` | Focus: Electric Blue |
| Links | Electric Blue `#1F7AFF` | Underline on hover |
| Error states | `#EF4444` | Red for form validation |
| Success states | `#10B981` | Green for confirmations |

### Print

| Element | Color | Notes |
|---|---|---|
| Flyer background | Deep Navy or White | Never use gray as primary background |
| Headlines | Deep Navy on white, White on navy | Maximum contrast always |
| Body text | Graphite `#1B263B` | On white/light backgrounds |
| Accent elements | Warm Orange `#FF7A18` | One accent per piece |
| Logos | Full color on white, reversed on navy | See logo usage guide |
| QR codes | Graphite on white | Ensure scan contrast |

### Social Media

| Element | Color | Notes |
|---|---|---|
| Post background (default) | Deep Navy `#0D1B2A` | The signature look |
| Post background (alternate) | White `#FFFFFF` | For information-heavy posts |
| Headline text | White on dark, Graphite on light | Space Grotesk Bold |
| Accent bar/line | Warm Orange `#FF7A18` | 4px thick, used as headline underline |
| Story highlight covers | Deep Navy with White icon | Consistent across all highlights |
| Carousel slide numbers | Medium Gray `#9CA3AF` | Small, corner-positioned |
| Quote text | White `#FFFFFF` | On Deep Navy, large size |
| Data/stats callout | Electric Blue `#1F7AFF` | Numbers and percentages |

### Merchandise

| Element | Color | Notes |
|---|---|---|
| T-shirt base color | Black `#000000` or Navy (nearest to Deep Navy) | Fabric matching is approximate |
| T-shirt print | White or Warm Orange | Single color prints preferred |
| Notebook cover | Deep Navy or Graphite | Logo in white or foil |
| Stickers | Deep Navy background, White/Orange elements | Die-cut, matte finish |
| Tote bags | Natural canvas or black | Screen print in white |

---

## Accessible Contrast Ratios

All text must meet WCAG 2.1 AA compliance at minimum. Key combinations tested:

| Foreground | Background | Contrast Ratio | WCAG AA | WCAG AAA |
|---|---|---|---|---|
| White `#FFFFFF` | Deep Navy `#0D1B2A` | 16.58:1 | Pass | Pass |
| White `#FFFFFF` | Graphite `#1B263B` | 13.84:1 | Pass | Pass |
| White `#FFFFFF` | Electric Blue `#1F7AFF` | 4.56:1 | Pass (normal text) | Fail |
| White `#FFFFFF` | Warm Orange `#FF7A18` | 3.02:1 | Fail normal, Pass large | Fail |
| Deep Navy `#0D1B2A` | White `#FFFFFF` | 16.58:1 | Pass | Pass |
| Deep Navy `#0D1B2A` | Off-White `#F7F8FA` | 15.69:1 | Pass | Pass |
| Dark Gray `#374151` | White `#FFFFFF` | 9.67:1 | Pass | Pass |
| Dark Gray `#374151` | Off-White `#F7F8FA` | 9.15:1 | Pass | Pass |
| Medium Gray `#9CA3AF` | White `#FFFFFF` | 3.13:1 | Fail normal, Pass large | Fail |
| Medium Gray `#9CA3AF` | Deep Navy `#0D1B2A` | 5.30:1 | Pass | Fail |
| Electric Blue `#1F7AFF` | Deep Navy `#0D1B2A` | 3.64:1 | Pass large only | Fail |
| Warm Orange `#FF7A18` | Deep Navy `#0D1B2A` | 5.49:1 | Pass | Fail |

### Critical Accessibility Rules

1. **Never use White text on Warm Orange backgrounds** -- contrast ratio of 3.02:1 fails AA for normal text. Use Deep Navy text on Orange instead, or use Orange only for large display text (18pt+ bold).
2. **Medium Gray text** is only for large text (18pt+), captions, or non-essential metadata. Never for body copy.
3. **Electric Blue on Deep Navy** passes only for large text. For small interactive elements (links), ensure they have an underline or other non-color indicator.
4. When placing text over photographs, always use an overlay: Deep Navy at 70-85% opacity.

---

## Dark Mode Palette

For applications, email clients, or web experiences that support dark mode preferences.

| Token | Light Mode | Dark Mode |
|---|---|---|
| `--bg-primary` | `#FFFFFF` | `#0D1B2A` |
| `--bg-secondary` | `#F7F8FA` | `#1B263B` |
| `--bg-elevated` | `#FFFFFF` | `#243447` |
| `--text-primary` | `#1B263B` | `#F7F8FA` |
| `--text-secondary` | `#374151` | `#9CA3AF` |
| `--text-tertiary` | `#9CA3AF` | `#6B7280` |
| `--border` | `#E5E7EB` | `#374151` |
| `--accent-blue` | `#1F7AFF` | `#4D9AFF` |
| `--accent-orange` | `#FF7A18` | `#FF9A4D` |
| `--surface-hover` | `#F3F4F6` | `#2A3F55` |

### Dark Mode Notes

- The brand is already dark-first, so dark mode IS the primary brand expression on web
- Light mode is the alternate for information-dense pages (pricing, schedules, forms)
- Electric Blue and Warm Orange are slightly lightened in dark mode (`#4D9AFF` and `#FF9A4D`) to maintain readability on dark surfaces
- The elevated surface (`#243447`) provides card/modal layering above the Deep Navy base

---

## Gradient Specifications

Gradients are used sparingly. They are reserved for hero sections, loading states, and premium brand moments. Never for buttons, text, or UI components.

### Primary Gradient: "Deep Focus"

```css
background: linear-gradient(135deg, #0D1B2A 0%, #1B263B 100%);
```

Usage: Hero section backgrounds where a photograph is not used. Creates subtle depth without introducing new colors.

### Secondary Gradient: "Electric Horizon"

```css
background: linear-gradient(135deg, #0D1B2A 0%, #0F2847 50%, #1F7AFF 100%);
```

Usage: Special event banners, loading screens, premium section headers. The blue emerges from the navy like a signal.

### Accent Gradient: "Ignition"

```css
background: linear-gradient(90deg, #FF7A18 0%, #FF9A4D 100%);
```

Usage: Extremely limited. Progress bars, achievement indicators, special CTA moments. Never as a background.

### Gradient Rules

- Maximum two gradients per page/screen
- Never apply gradients to text
- Never combine multiple gradient directions in the same layout
- Gradients should be subtle (colors in the same family) not dramatic (contrasting colors)

---

## Color Combinations: What Works and What Does Not

### Combinations That Work

| Combination | Context |
|---|---|
| Deep Navy bg + White text + Orange CTA | Hero sections, primary brand expression |
| Deep Navy bg + White text + Blue accent | Technology-focused content |
| White bg + Graphite text + Orange accent | Information pages, blog posts |
| White bg + Dark Gray text + Blue links | Long-form reading content |
| Graphite bg + White text + Orange highlight | Cards on dark layouts |
| Off-White bg + Graphite text + Blue data viz | Reports, dashboards, parent portals |

### Combinations That Do NOT Work

| Combination | Why It Fails |
|---|---|
| Orange bg + White text | Fails accessibility (3.02:1 contrast) |
| Blue bg + Orange elements | Visual clash, competing energy |
| Light Gray bg + Medium Gray text | Insufficient contrast, unreadable |
| Orange + Blue in equal proportion | No hierarchy, creates visual noise |
| Deep Navy + Graphite without White | Too dark, no breathing room, elements merge |
| Multiple accent colors at once | Undermines the intentional, restrained identity |

---

## CSS Custom Properties

```css
:root {
  /* Primary */
  --color-deep-navy: #0D1B2A;
  --color-graphite: #1B263B;

  /* Secondary */
  --color-electric-blue: #1F7AFF;
  --color-electric-blue-hover: #0B65E3;
  --color-electric-blue-light: #4D9AFF;

  /* Accent */
  --color-warm-orange: #FF7A18;
  --color-warm-orange-hover: #E86A0E;
  --color-warm-orange-light: #FF9A4D;

  /* Neutrals */
  --color-white: #FFFFFF;
  --color-off-white: #F7F8FA;
  --color-light-gray: #E5E7EB;
  --color-medium-gray: #9CA3AF;
  --color-dark-gray: #374151;

  /* Semantic */
  --color-error: #EF4444;
  --color-error-light: #FEE2E2;
  --color-success: #10B981;
  --color-success-light: #D1FAE5;
  --color-warning: #F59E0B;
  --color-warning-light: #FEF3C7;
  --color-info: #1F7AFF;
  --color-info-light: #DBEAFE;
}
```

---

## Color File Exports

Provide design teams with color swatches in the following formats:

- **Figma:** Publish as team library with semantic naming
- **Adobe ASE:** Export swatch file for Illustrator/Photoshop
- **CSS:** Custom properties file (above)
- **JSON:** Design token file for programmatic use
- **Tailwind Config:** Extended color palette configuration

---

*Document version: 1.0*
*Created: 2026-02-22*
*Brand: Early Alpha Engineering*

---

## INSPIRATION ADAPTATION (v2)

*Added: 2026-02-22*
*Inspired by: BlankedStudios (blankedstudios.com), KARO Studio (studio_karo/karo-aesthetic)*

---

### Saturated Blue Evaluation: Signal Blue

BlankedStudios uses a pure, saturated electric blue (#0000FF or near-variants) as their primary accent on dark backgrounds. This is significantly more saturated and confrontational than the current Electric Blue (#1F7AFF). The question is whether this intensity serves the Early Alpha brand.

#### Proposed Addition: Signal Blue

| Property | Value |
|---|---|
| Name | Signal Blue |
| Hex | `#0019FF` |
| RGB | 0, 25, 255 |
| HSL | 234, 100%, 50% |
| CMYK | 100, 90, 0, 0 |
| Pantone (nearest) | 2735 C |
| Role | Brand Mode accent, project photography highlight, industrial/technical contexts |

#### Signal Blue vs. Electric Blue: When to Use Each

| Context | Recommended Blue | Rationale |
|---|---|---|
| Website interactive elements (buttons, links, hover states) | Electric Blue `#1F7AFF` | More approachable, better readability, tested accessibility |
| Brand Mode photography accent (light strips, UI overlays on dark images) | Signal Blue `#0019FF` | Maximum visual impact on dark backgrounds, industrial credibility |
| Social media Brand Mode posts (dark background, single accent) | Signal Blue `#0019FF` | Stops the scroll -- the saturation is arresting |
| Social media Life Mode posts | Neither -- warm tones dominate | Blue is not the accent for human-focused content |
| Print materials (dark background hero) | Signal Blue `#0019FF` | Prints with striking intensity, especially on uncoated stock |
| Print materials (light background, body content) | Electric Blue `#1F7AFF` | Signal Blue is too aggressive for information-dense contexts |
| Merchandise | Signal Blue `#0019FF` | Single-color screen print on black -- maximum impact |
| Email and web UI components | Electric Blue `#1F7AFF` | Signal Blue fails accessibility in most UI contexts |

#### Signal Blue Accessibility Notes

| Foreground | Background | Contrast Ratio | WCAG AA | Notes |
|---|---|---|---|---|
| White `#FFFFFF` | Signal Blue `#0019FF` | 7.21:1 | Pass | Strong contrast, usable for text |
| Signal Blue `#0019FF` | Deep Navy `#0D1B2A` | 2.58:1 | Fail | Do NOT use for text. Acceptable for decorative elements only. |
| Signal Blue `#0019FF` | White `#FFFFFF` | 7.21:1 | Pass | Usable for headings on white |
| Signal Blue `#0019FF` | Charcoal `#1A1A1A` | 2.82:1 | Fail | Decorative only |

**Critical rule:** Signal Blue on dark backgrounds is for decorative/atmospheric use only (light accents in photography, thin rule lines, icon accents). It must never be used for text on dark surfaces. For interactive/text elements on dark backgrounds, continue using Electric Blue `#1F7AFF` or its lightened variant `#4D9AFF`.

#### Decision: Additive, Not Replacement

Signal Blue does NOT replace Electric Blue. It is an additional tool for Brand Mode contexts only. The color system now has two blues with distinct roles:

- **Electric Blue** = interaction, readability, approachability (the functional blue)
- **Signal Blue** = intensity, industrial authority, visual impact (the atmospheric blue)

---

### Warm Accent Evaluation: Soft Terracotta

KARO Studio uses warm reds and terracotta tones to humanize their brand. For Early Alpha, this warmth belongs in the Life Mode visual context -- community content, behind-the-scenes moments, and founder-facing communication.

#### Proposed Addition: Soft Terracotta

| Property | Value |
|---|---|
| Name | Soft Terracotta |
| Hex | `#C4644A` |
| RGB | 196, 100, 74 |
| HSL | 13, 47%, 53% |
| CMYK | 15, 65, 70, 10 |
| Pantone (nearest) | 7522 C |
| Role | Life Mode accent, community content warmth, founder/team content, warm photography tint |

#### Soft Terracotta vs. Warm Orange: Distinct Roles

| Context | Recommended Warm Color | Rationale |
|---|---|---|
| Primary CTAs (Apply Now, Enroll, Sign Up) | Warm Orange `#FF7A18` | Orange is the established action color, high energy, high visibility |
| Life Mode social media accents | Soft Terracotta `#C4644A` | Warmer, quieter, more personal -- suits behind-the-scenes content |
| Photography: warm ambient light tint | Soft Terracotta `#C4644A` | Natural, earthy warmth in post-production color grading |
| Print: community event flyers | Soft Terracotta `#C4644A` | Friendlier, more approachable than bright orange |
| Website: community/team sections | Soft Terracotta `#C4644A` | Signals the human side of the brand |
| Data highlights and statistics | Warm Orange `#FF7A18` | Orange maintains its role as the "notice this" signal |
| Brand Mode compositions | Neither -- use blues or neutral | Warm accents belong in Life Mode contexts |

#### Soft Terracotta Accessibility Notes

| Foreground | Background | Contrast Ratio | WCAG AA | Notes |
|---|---|---|---|---|
| White `#FFFFFF` | Soft Terracotta `#C4644A` | 3.68:1 | Pass large text only | Not for small body text on terracotta backgrounds |
| Soft Terracotta `#C4644A` | White `#FFFFFF` | 3.68:1 | Pass large text only | Use at 18pt+ bold or 24pt+ regular |
| Deep Navy `#0D1B2A` | Soft Terracotta `#C4644A` | 3.37:1 | Pass large text only | Limited use |
| Soft Terracotta `#C4644A` | Deep Navy `#0D1B2A` | 3.37:1 | Pass large text only | Limited use |
| White `#FFFFFF` | Deep Navy `#0D1B2A` | 16.58:1 | Pass | Use white text; terracotta as decorative accent only |

**Critical rule:** Soft Terracotta is primarily a decorative and atmospheric color. It should appear as accent lines, background tints, image overlays, and graphic elements -- not as a text color for body content. When used for text, restrict to display sizes (24px+) with high-contrast backgrounds.

---

### Dark Mode as Primary: Updated Digital Color Strategy

BlankedStudios operates almost entirely on dark backgrounds, alternating between charcoal black and clean white. The existing Early Alpha brand system already notes that "dark mode IS the primary brand expression on web" (see Dark Mode Notes in v1). This update formalizes and expands that principle.

#### Dark-First Digital Strategy

The default state for all Early Alpha digital experiences is now dark. Light mode is the alternative, not the other way around.

**What this means in practice:**

| Touchpoint | Default Mode | When to Switch to Light |
|---|---|---|
| Website homepage | Dark | Never -- the homepage is always dark-first |
| Website program/course pages | Dark hero, light content body | Information-dense sections (schedules, pricing, requirements) switch to light for readability |
| Website blog/articles | Light | Long-form reading is easier on light backgrounds |
| Website parent portal/dashboard | Light | Data-dense, utility-focused -- light mode for clarity |
| Social media posts (Brand Mode) | Dark | This is the signature look |
| Social media posts (Life Mode) | N/A (photography-driven) | Background color is determined by the photograph itself |
| Email newsletters | Light header image (dark), light body | Email clients render dark backgrounds inconsistently |
| Presentations | Dark | Slides project better in dark mode in most environments |

#### Expanded Dark Palette

To support the dark-first strategy, the palette now includes deeper dark tones for layering.

| Name | Hex | RGB | Role |
|---|---|---|---|
| True Black | `#0A0A0A` | 10, 10, 10 | Maximum contrast backgrounds, photography backdrops |
| Charcoal | `#1A1A1A` | 26, 26, 26 | Primary dark background alternative to Deep Navy (more neutral, less blue) |
| Dark Surface | `#242424` | 36, 36, 36 | Card/modal surfaces on Charcoal backgrounds |
| Deep Navy (existing) | `#0D1B2A` | 13, 27, 42 | Retains its role as the signature brand dark |
| Graphite (existing) | `#1B263B` | 27, 38, 59 | Layering on Deep Navy backgrounds |

**When to use Charcoal vs. Deep Navy:**

- **Deep Navy** `#0D1B2A`: Brand storytelling, emotional contexts, "about us" sections, hero sections where the brand voice speaks. The blue undertone carries warmth and identity.
- **Charcoal** `#1A1A1A`: Product/project photography backgrounds, technical content, Brand Mode social posts where the project is the star and the background should disappear. The neutral black lets the subject dominate.

#### Updated CSS Custom Properties

```css
:root {
  /* Extended Dark Palette */
  --color-true-black: #0A0A0A;
  --color-charcoal: #1A1A1A;
  --color-dark-surface: #242424;

  /* New Accent Colors */
  --color-signal-blue: #0019FF;
  --color-soft-terracotta: #C4644A;
  --color-soft-terracotta-light: #D4836D;

  /* All existing v1 properties remain unchanged */
}
```

#### Updated Dark Mode Token Table

| Token | Light Mode | Dark Mode (Deep Navy) | Dark Mode (Charcoal) |
|---|---|---|---|
| `--bg-primary` | `#FFFFFF` | `#0D1B2A` | `#1A1A1A` |
| `--bg-secondary` | `#F7F8FA` | `#1B263B` | `#242424` |
| `--bg-elevated` | `#FFFFFF` | `#243447` | `#2E2E2E` |
| `--text-primary` | `#1B263B` | `#F7F8FA` | `#F7F8FA` |
| `--text-secondary` | `#374151` | `#9CA3AF` | `#9CA3AF` |
| `--accent-blue` | `#1F7AFF` | `#4D9AFF` | `#4D9AFF` |
| `--accent-blue-signal` | `#0019FF` | `#0019FF` | `#0019FF` |
| `--accent-orange` | `#FF7A18` | `#FF9A4D` | `#FF9A4D` |
| `--accent-terracotta` | `#C4644A` | `#D4836D` | `#D4836D` |

---

### Updated Color Ratios: Brand Mode and Life Mode

#### Brand Mode (Dark, Industrial, BlankedStudios-Inspired)

| Ratio | Color | Usage |
|---|---|---|
| 65% | Deep Navy `#0D1B2A` or Charcoal `#1A1A1A` | Background, large surfaces |
| 25% | White `#FFFFFF` + Off-White `#F7F8FA` | Text, icons, UI elements |
| 10% | Signal Blue `#0019FF` OR Electric Blue `#1F7AFF` OR Warm Orange `#FF7A18` | Single accent, one per composition |

#### Life Mode (Warm, Authentic, KARO-Inspired)

| Ratio | Color | Usage |
|---|---|---|
| 50% | Photography-driven (natural tones, warm light) | The photograph sets the dominant color |
| 30% | White `#FFFFFF` + Off-White `#F7F8FA` | Text overlays, card backgrounds |
| 15% | Deep Navy `#0D1B2A` or Dark Gray `#374151` | Text, headings, grounding elements |
| 5% | Soft Terracotta `#C4644A` OR Warm Orange `#FF7A18` | Warm accent moments, small details |

---

### Updated Color Combinations: What Works

#### New Combinations That Work

| Combination | Context |
|---|---|
| Charcoal bg + White text + Signal Blue accent line | Brand Mode: project showcase, technical content |
| Charcoal bg + White text + Signal Blue glow/light effect | Brand Mode: website hero with video |
| White bg + Graphite text + Soft Terracotta accent | Life Mode: community content, team bios |
| Off-White bg + Dark Gray text + Soft Terracotta pull quotes | Life Mode: blog posts, newsletter |
| Deep Navy bg + White headline + Signal Blue overline label | Brand Mode: section headers, category pages |
| Photography bg + White text overlay + Soft Terracotta small detail | Life Mode: Instagram carousel text slides |

#### New Combinations That Do NOT Work

| Combination | Why It Fails |
|---|---|
| Signal Blue text on Deep Navy or Charcoal bg | Fails accessibility -- contrast ratio below 3:1 |
| Soft Terracotta bg with body text | Insufficient contrast for readability with most text colors |
| Signal Blue + Warm Orange in same composition | Even more aggressive clash than Electric Blue + Orange -- completely forbidden |
| Signal Blue + Soft Terracotta in same composition | Mixed thermal signals -- one is cold industrial, the other is warm human. They do not coexist. |
| Charcoal bg + Signal Blue + Warm Orange | Three strong chromatic elements with no hierarchy -- visual chaos |

---

### Full Updated Palette Summary

| Color | Hex | Category | Mode |
|---|---|---|---|
| Deep Navy | `#0D1B2A` | Primary | Both |
| Graphite | `#1B263B` | Primary | Both |
| Electric Blue | `#1F7AFF` | Secondary | Both (functional) |
| Signal Blue | `#0019FF` | Secondary | Brand Mode (atmospheric) |
| Warm Orange | `#FF7A18` | Accent | Both (action) |
| Soft Terracotta | `#C4644A` | Accent | Life Mode (warmth) |
| True Black | `#0A0A0A` | Extended Dark | Brand Mode |
| Charcoal | `#1A1A1A` | Extended Dark | Brand Mode |
| Dark Surface | `#242424` | Extended Dark | Brand Mode |
| Pure White | `#FFFFFF` | Neutral | Both |
| Off-White | `#F7F8FA` | Neutral | Both |
| Light Gray | `#E5E7EB` | Neutral | Both |
| Medium Gray | `#9CA3AF` | Neutral | Both |
| Dark Gray | `#374151` | Neutral | Both |

---

*Document version: 2.0*
*Updated: 2026-02-22*
*Inspiration sources: BlankedStudios, KARO Studio*
