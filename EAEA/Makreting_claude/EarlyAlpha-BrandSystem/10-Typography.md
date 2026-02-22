# 10 - Typography

## Early Alpha Engineering | Brand System

---

## Typography Philosophy

Typography is the primary structural element of the Early Alpha brand. When all photography is removed, when all color is stripped away, the typography alone must communicate: precision, confidence, and forward motion.

Three typefaces. No exceptions. Each has a defined role. Together they create a typographic system that feels engineered -- because it is.

---

## Typeface Selection

### Headings: Space Grotesk

| Property | Value |
|---|---|
| Typeface | Space Grotesk |
| Classification | Geometric sans-serif |
| Designer | Florian Karsten |
| Available Weights | 300 Light, 400 Regular, 500 Medium, 600 SemiBold, 700 Bold |
| License | SIL Open Font License 1.1 (free for commercial use) |
| Download | [Google Fonts](https://fonts.google.com/specimen/Space+Grotesk) |

**Why Space Grotesk:**

Space Grotesk was designed for technology-forward contexts. Its geometric construction communicates engineering precision while its slightly humanist proportions prevent it from feeling robotic. The name itself -- "Space" -- aligns with the brand's futuristic positioning.

Key characteristics that serve the brand:
- Geometric letterforms suggest systems thinking and structure
- The distinctive "G" and "a" provide visual interest without being decorative
- Excellent readability at large sizes (headlines, hero text, posters)
- Monospaced sibling (Space Mono) exists for technical contexts, maintaining family coherence
- Variable font support enables precise weight tuning for web performance

**Alternatives (only if Space Grotesk is unavailable):**
1. Satoshi -- Similar geometric quality, slightly warmer
2. General Sans -- Clean and modern, less distinctive
3. Outfit -- Geometric with good weight range

### Body: Inter

| Property | Value |
|---|---|
| Typeface | Inter |
| Classification | Neo-grotesque sans-serif |
| Designer | Rasmus Andersson |
| Available Weights | 100-900 (variable) |
| License | SIL Open Font License 1.1 (free for commercial use) |
| Download | [Google Fonts](https://fonts.google.com/specimen/Inter) or [rsms.me/inter](https://rsms.me/inter/) |

**Why Inter:**

Inter was designed specifically for computer screens. Its tall x-height, open apertures, and carefully tuned letter-spacing make it one of the most readable typefaces at small sizes on screens. For a brand that lives primarily online, this is non-negotiable.

Key characteristics that serve the brand:
- Optimized for screen readability at 14-16px body sizes
- Tabular number feature for data display (workshop schedules, pricing, metrics)
- Extensive weight range allows for typographic hierarchy within a single family
- Ubiquitous enough to render reliably across all platforms and email clients
- Variable font reduces file size versus loading multiple static weights

### Code/Technical: JetBrains Mono

| Property | Value |
|---|---|
| Typeface | JetBrains Mono |
| Classification | Monospaced |
| Designer | Philipp Nurullin, Konstantin Bulenkov |
| Available Weights | 100 Thin through 800 ExtraBold |
| License | SIL Open Font License 1.1 (free for commercial use) |
| Download | [JetBrains](https://www.jetbrains.com/lp/mono/) or [Google Fonts](https://fonts.google.com/specimen/JetBrains+Mono) |

**Why JetBrains Mono:**

JetBrains Mono is designed for code readability. In a robotics and engineering education brand, code appears frequently -- in workshop materials, social media content, and marketing that references programming concepts. Having a dedicated, beautiful monospaced font elevates these moments from afterthought to design feature.

Key characteristics that serve the brand:
- Increased height of lowercase letters for readability
- Distinctive ligatures for programming contexts (=>, !=, <=)
- Clean and modern appearance that doesn't feel dated
- Designed for extended reading of code, not just display
- Signals technical credibility without explanation

---

## Type Scale

### Web Scale (Desktop)

| Level | Font | Size (rem) | Size (px) | Weight | Line Height | Letter Spacing | Usage |
|---|---|---|---|---|---|---|---|
| Display | Space Grotesk | 3.5rem | 56px | 700 Bold | 1.1 | -0.02em | Hero headlines, landing pages |
| H1 | Space Grotesk | 2.5rem | 40px | 700 Bold | 1.15 | -0.015em | Page titles |
| H2 | Space Grotesk | 2rem | 32px | 600 SemiBold | 1.2 | -0.01em | Section headings |
| H3 | Space Grotesk | 1.5rem | 24px | 600 SemiBold | 1.25 | -0.005em | Subsection headings |
| H4 | Space Grotesk | 1.25rem | 20px | 500 Medium | 1.3 | 0 | Card titles, labels |
| H5 | Inter | 1rem | 16px | 600 SemiBold | 1.4 | 0.02em | Overlines, categories |
| Body Large | Inter | 1.125rem | 18px | 400 Regular | 1.6 | 0 | Lead paragraphs, introductions |
| Body | Inter | 1rem | 16px | 400 Regular | 1.6 | 0 | Default body text |
| Body Small | Inter | 0.875rem | 14px | 400 Regular | 1.5 | 0.005em | Captions, secondary text |
| Caption | Inter | 0.75rem | 12px | 500 Medium | 1.4 | 0.02em | Metadata, timestamps |
| Code Block | JetBrains Mono | 0.875rem | 14px | 400 Regular | 1.7 | 0 | Code snippets, technical data |
| Code Inline | JetBrains Mono | 0.85rem | ~13.6px | 400 Regular | inherit | 0 | Inline code references |
| Button Large | Inter | 1rem | 16px | 600 SemiBold | 1 | 0.02em | Primary CTAs |
| Button Default | Inter | 0.875rem | 14px | 600 SemiBold | 1 | 0.02em | Standard buttons |
| Button Small | Inter | 0.75rem | 12px | 600 SemiBold | 1 | 0.03em | Compact buttons |
| Nav Link | Inter | 0.875rem | 14px | 500 Medium | 1 | 0.02em | Navigation items |
| Overline | Inter | 0.75rem | 12px | 600 SemiBold | 1.4 | 0.1em | Section labels (uppercase) |

### Web Scale (Mobile, below 768px)

| Level | Size (rem) | Size (px) | Notes |
|---|---|---|---|
| Display | 2.25rem | 36px | Reduced from 56px |
| H1 | 1.875rem | 30px | Reduced from 40px |
| H2 | 1.5rem | 24px | Reduced from 32px |
| H3 | 1.25rem | 20px | Reduced from 24px |
| H4 | 1.125rem | 18px | Reduced from 20px |
| Body Large | 1rem | 16px | Same readability |
| Body | 1rem | 16px | Never below 16px on mobile |
| Body Small | 0.875rem | 14px | Minimum readable size |

### Print Scale

| Level | Font | Size (pt) | Weight | Leading | Usage |
|---|---|---|---|---|---|
| Display | Space Grotesk | 48-72pt | Bold | 100% of size | Posters, banners |
| Headline | Space Grotesk | 28-36pt | Bold | 110% | Flyer headlines |
| Subheadline | Space Grotesk | 18-24pt | SemiBold | 120% | Section titles |
| Body | Inter | 10-11pt | Regular | 140% (14-15.4pt) | Paragraphs, descriptions |
| Caption | Inter | 8-9pt | Medium | 130% | Fine print, footnotes |
| Technical | JetBrains Mono | 9-10pt | Regular | 150% | Code examples, specs |

---

## Hierarchy Rules

### Rule 1: Two Levels of Contrast Minimum

Every text composition must have at least two clearly distinct typographic levels. A headline and body text must differ in at least two properties (size, weight, typeface, or color).

**Correct:** Space Grotesk 32px Bold + Inter 16px Regular (differs in typeface, size, and weight)
**Incorrect:** Inter 18px SemiBold + Inter 16px Regular (too similar, hierarchy is unclear)

### Rule 2: Space Grotesk is for Impact Only

Space Grotesk never appears below 20px (1.25rem). It is a display/headline typeface. The moment it appears at body text sizes, it loses its authority and the system breaks down.

### Rule 3: Maximum Three Levels Per Section

No single content section should require more than three typographic levels. If it does, the content needs restructuring, not more type variations.

**Correct hierarchy for a section:**
- Level 1: Section heading (Space Grotesk H2)
- Level 2: Body text (Inter Body)
- Level 3: Caption or metadata (Inter Caption)

### Rule 4: JetBrains Mono is Contextual

JetBrains Mono appears only in these specific contexts:
- Code snippets and blocks
- Technical specifications
- Data displays where monospaced alignment matters
- Design accent (sparingly): timestamps, version numbers, technical labels
- Social media: when showing code as content

It never replaces Inter for general body text or UI labels.

### Rule 5: Uppercase is Earned

All-caps text is reserved for:
- Overlines and section labels (12px, 0.1em letter-spacing)
- Button text
- Navigation items (optional, brand's discretion)
- Short labels (3 words maximum)

Never set full sentences in uppercase. Never set paragraphs in uppercase.

### Rule 6: Weight Distribution

Each composition should use a maximum of three weights:
- Bold/SemiBold for headlines
- Regular for body text
- Medium for UI elements and emphasis

Avoid Light (300) weight in digital contexts -- it becomes too thin on lower-resolution screens.

---

## Font Pairing Rules

### Pairing 1: Standard Brand Pair (most common)

**Space Grotesk Bold** (headline) + **Inter Regular** (body)

Use for: website pages, social media posts, print materials, presentations. This is the default pair for 90% of brand communications.

### Pairing 2: Technical Content

**Space Grotesk SemiBold** (headline) + **Inter Regular** (body) + **JetBrains Mono Regular** (code/data)

Use for: workshop materials, curriculum documents, blog posts about technology, any content featuring code.

### Pairing 3: Data-Heavy

**Inter SemiBold** (labels) + **Inter Regular** (descriptions) + **JetBrains Mono Regular** (numbers/data)

Use for: dashboards, reports, parent progress updates, pricing tables. Space Grotesk is omitted because at the sizes needed for data-dense layouts, Inter is more readable.

### Pairing 4: Minimal Impact

**Space Grotesk Bold** (headline only) + whitespace

Use for: posters, social media quotes, merchandise. A single line of Space Grotesk Bold on a solid background. No body text needed.

### Pairings to AVOID

| Combination | Problem |
|---|---|
| Space Grotesk + any serif | Conflicting personalities; serif feels traditional, brand is future-forward |
| JetBrains Mono for body text | Monospaced fonts are hard to read in paragraphs |
| Inter Bold for headlines | Too generic; loses the distinct brand voice Space Grotesk provides |
| Any decorative or display font | Breaks the engineered, systematic aesthetic |
| Handwritten or script fonts | Incompatible with brand personality at every level |

---

## Web Specifications

### Google Fonts Loading

```html
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
```

### CSS Implementation

```css
:root {
  --font-heading: 'Space Grotesk', system-ui, sans-serif;
  --font-body: 'Inter', system-ui, sans-serif;
  --font-mono: 'JetBrains Mono', 'Fira Code', 'Courier New', monospace;
}

/* Base */
body {
  font-family: var(--font-body);
  font-size: 1rem;
  font-weight: 400;
  line-height: 1.6;
  color: var(--color-dark-gray);
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
  text-rendering: optimizeLegibility;
}

/* Headings */
h1, h2, h3, h4 {
  font-family: var(--font-heading);
  color: var(--color-graphite);
  margin-top: 0;
}

h1 {
  font-size: 2.5rem;
  font-weight: 700;
  line-height: 1.15;
  letter-spacing: -0.015em;
}

h2 {
  font-size: 2rem;
  font-weight: 600;
  line-height: 1.2;
  letter-spacing: -0.01em;
}

h3 {
  font-size: 1.5rem;
  font-weight: 600;
  line-height: 1.25;
  letter-spacing: -0.005em;
}

h4 {
  font-size: 1.25rem;
  font-weight: 500;
  line-height: 1.3;
}

/* Body variations */
.text-lead {
  font-size: 1.125rem;
  line-height: 1.6;
}

.text-small {
  font-size: 0.875rem;
  line-height: 1.5;
  letter-spacing: 0.005em;
}

.text-caption {
  font-size: 0.75rem;
  font-weight: 500;
  line-height: 1.4;
  letter-spacing: 0.02em;
  color: var(--color-medium-gray);
}

/* Overline */
.text-overline {
  font-family: var(--font-body);
  font-size: 0.75rem;
  font-weight: 600;
  line-height: 1.4;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  color: var(--color-electric-blue);
}

/* Code */
code, pre {
  font-family: var(--font-mono);
}

code {
  font-size: 0.85em;
  padding: 0.125em 0.375em;
  background-color: var(--color-off-white);
  border-radius: 4px;
}

pre {
  font-size: 0.875rem;
  line-height: 1.7;
  padding: 1.5rem;
  background-color: var(--color-deep-navy);
  color: var(--color-off-white);
  border-radius: 8px;
  overflow-x: auto;
}

/* Dark background text */
.on-dark h1,
.on-dark h2,
.on-dark h3,
.on-dark h4 {
  color: var(--color-white);
}

.on-dark p {
  color: var(--color-off-white);
}

/* Responsive */
@media (max-width: 767px) {
  h1 { font-size: 1.875rem; }
  h2 { font-size: 1.5rem; }
  h3 { font-size: 1.25rem; }
  h4 { font-size: 1.125rem; }
}
```

### Performance Notes

- Load only the weights you need: 400, 500, 600 for Inter; 500, 600, 700 for Space Grotesk; 400 for JetBrains Mono
- Use `font-display: swap` to prevent invisible text during load
- Consider self-hosting fonts for faster loading and GDPR compliance (no Google Fonts requests from EU users)
- Variable font versions of Inter and Space Grotesk reduce total file size versus multiple static weights
- Total font payload target: under 150KB for all three families

---

## Print Specifications

### Minimum Sizes

| Context | Minimum Font Size |
|---|---|
| Body text in brochures | 10pt |
| Footnotes and legal | 7pt |
| Business card details | 8pt |
| Poster body text (read at 1-2 meters) | 18pt |
| Poster headline (read at 3+ meters) | 48pt minimum |
| Banner headline (read at 5+ meters) | 72pt minimum |

### Print Considerations

- Space Grotesk Bold tracks tighter in print than on screen. At display sizes (48pt+), set letter-spacing to -3% for optimal visual density.
- Inter Regular at 10pt needs 14pt leading (140%) for comfortable reading in print.
- JetBrains Mono in print requires slightly more leading than on screen: 160% minimum.
- For offset printing, ensure all fonts are embedded or converted to outlines.

---

## License Summary

| Typeface | License | Commercial Use | Modification | Distribution |
|---|---|---|---|---|
| Space Grotesk | SIL OFL 1.1 | Yes, free | Yes | Yes, with license |
| Inter | SIL OFL 1.1 | Yes, free | Yes | Yes, with license |
| JetBrains Mono | SIL OFL 1.1 | Yes, free | Yes | Yes, with license |

All three typefaces are fully free for commercial use with no licensing fees. The SIL Open Font License permits use in any project, including commercial products, and allows modification. The only requirement is that modified versions cannot be sold by themselves and must carry a different name.

---

*Document version: 1.0*
*Created: 2026-02-22*
*Brand: Early Alpha Engineering*

---

## INSPIRATION ADAPTATION (v2)

*Added: 2026-02-22*
*Inspired by: BlankedStudios (blankedstudios.com), Teenage Engineering (teenage.engineering)*

---

### Condensed/Monospaced Display Font: Industrial Credibility Layer

BlankedStudios and Teenage Engineering both use monospaced or condensed all-caps typography for headings and category labels to signal industrial seriousness. The current Early Alpha system uses Space Grotesk (geometric sans-serif) for headings and JetBrains Mono for code contexts. This update introduces a fourth typeface role: a condensed monospaced display font for industrial-register moments.

#### Proposed Addition: Space Mono (Condensed Display Role)

| Property | Value |
|---|---|
| Typeface | Space Mono |
| Classification | Monospaced |
| Designer | Colophon Foundry |
| Available Weights | 400 Regular, 700 Bold |
| License | SIL Open Font License 1.1 (free for commercial use) |
| Download | [Google Fonts](https://fonts.google.com/specimen/Space+Mono) |

**Why Space Mono:**

Space Mono is the monospaced sibling of Space Grotesk -- they share the same design DNA. This makes the pairing inherently harmonious. The monospaced construction creates the industrial, technical register that BlankedStudios achieves with their condensed type, while maintaining family coherence with the existing heading typeface.

Key characteristics that serve the brand:
- Monospaced width creates the rigid, engineered rhythm associated with industrial design and terminal interfaces
- Set in all-caps with wide letter-spacing, it produces the exact aesthetic seen on BlankedStudios' section headers
- Bold weight at large sizes (36px+) has genuine visual authority
- The "Space" family connection to Space Grotesk means the two fonts share geometric proportions and feel related, not random
- Available as a variable font for web performance

**Alternatives (if Space Mono does not suit):**
1. **IBM Plex Mono** -- More neutral, slightly wider. Good for brands that want industrial without quirk.
2. **GT America Mono** -- Premium option (requires license purchase). Highly refined, condensed proportions. The most BlankedStudios-adjacent choice.
3. **Roboto Mono** -- Clean, widely available. Less personality but reliable.

#### Why Not Replace JetBrains Mono?

JetBrains Mono remains the code/technical typeface. Its role is functional: making code readable in workshops, materials, and on-screen. Space Mono's role is atmospheric: creating the industrial design voice in headings and labels. They serve different purposes and should not be confused.

| Typeface | Role | Context | Sizes |
|---|---|---|---|
| JetBrains Mono | Code readability | Code blocks, technical data, specs, inline code | 12-16px |
| Space Mono | Industrial display | Section labels, category headers, overlines, Brand Mode captions | 10-14px (labels) or 36px+ (display) |

---

### All-Caps Treatment: Expanded Usage

The v1 system reserves all-caps for overlines, buttons, navigation, and short labels (3 words maximum). Inspired by BlankedStudios' extensive use of all-caps monospaced headings, this update expands the permissible contexts for uppercase treatment.

#### Updated All-Caps Rules

**Space Mono all-caps is now permitted for:**

| Context | Font | Size | Letter Spacing | Example |
|---|---|---|---|---|
| Section category labels | Space Mono Bold | 10-12px | 0.15em | `WORKSHOP SERIES` |
| Project collection names | Space Mono Bold | 12-14px | 0.12em | `COLLECTION: SIGNAL` |
| Page section identifiers | Space Mono Regular | 10-12px | 0.15em | `01 / ABOUT` |
| Image captions (Brand Mode) | Space Mono Regular | 10-12px | 0.10em | `BUILD 047 — MERIDIAN` |
| Navigation category headers | Space Mono Bold | 11-13px | 0.12em | `PROGRAMS` |
| Metadata and timestamps | Space Mono Regular | 10-11px | 0.08em | `2026.02.22 — SESSION 14` |
| Display headlines (single word or short phrase) | Space Mono Bold | 36-80px | 0.05-0.08em | `PRECISION.` |

**The original all-caps rules still apply for:**

| Context | Font | Size | Letter Spacing |
|---|---|---|---|
| Overlines above headings | Inter SemiBold | 12px | 0.10em |
| Button text | Inter SemiBold | 12-16px | 0.02-0.03em |
| Short UI labels | Inter Medium | 11-12px | 0.05em |

**All-caps remains FORBIDDEN for:**

- Full sentences (more than 5 words)
- Paragraphs of any length
- Body text
- Error messages or instructional text
- Space Grotesk at any size (Space Grotesk is never set in all-caps -- its geometric forms lose distinction in uppercase)

---

### Updated Typography Hierarchy: Industrial Meets Human

The type system now operates across two registers that map to the Brand Mode / Life Mode visual direction (see 08-Visual-Direction.md v2).

#### Industrial Register (Brand Mode)

Used for: website heroes, Brand Mode social posts, project showcases, event posters, merchandise.

| Level | Font | Size (Desktop) | Weight | Transform | Spacing | Usage |
|---|---|---|---|---|---|---|
| Display Hero | Space Grotesk | 80-140px | 700 Bold | Sentence case | -0.03em | Single-word or two-word hero headlines |
| Section Label | Space Mono | 10-12px | 700 Bold | UPPERCASE | 0.15em | Category identifiers above section headings |
| Section Heading | Space Grotesk | 32-48px | 700 Bold | Sentence case | -0.02em | Major section titles |
| Technical Caption | Space Mono | 10-12px | 400 Regular | UPPERCASE | 0.10em | Image captions, metadata, dates |
| Body (when needed) | Inter | 16-18px | 400 Regular | Sentence case | 0 | Minimal body text in Brand Mode |

**Example composition (Brand Mode social post):**
```
[Space Mono Bold, 11px, ALL CAPS, 0.15em spacing]
WORKSHOP SERIES 03

[Space Grotesk Bold, 48px, sentence case, -0.02em]
Build with precision.

[Space Mono Regular, 10px, ALL CAPS, 0.10em spacing]
EARLY ALPHA ENGINEERING — 2026
```

#### Human Register (Life Mode)

Used for: Instagram carousels, behind-the-scenes content, blog posts, newsletters, community communications.

| Level | Font | Size (Desktop) | Weight | Transform | Spacing | Usage |
|---|---|---|---|---|---|---|
| Section Heading | Space Grotesk | 24-36px | 600 SemiBold | Sentence case | -0.01em | Warmer, slightly smaller than Brand Mode |
| Body | Inter | 16px | 400 Regular | Sentence case | 0 | Standard readable body text |
| Pull Quote | Space Grotesk | 20-28px | 500 Medium | Sentence case | -0.005em | Highlighted quotes, key statements |
| Caption | Inter | 14px | 400 Regular | Sentence case | 0 | Image captions, dates, descriptions |
| Small Detail | Inter | 12px | 500 Medium | Sentence case | 0.02em | Metadata, secondary information |

**Example composition (Life Mode Instagram carousel text slide):**
```
[Space Grotesk SemiBold, 28px, sentence case]
What happened in
this week's session.

[Inter Regular, 16px, sentence case]
Three students tackled their first PCB design.
The concentration in the room was remarkable.

[Inter Medium, 12px, sentence case]
Workshop 14 — February 2026
```

---

### Updated Font Pairing Rules

#### Pairing 5: Industrial Brand (NEW)

**Space Mono Bold** (label/overline, all-caps) + **Space Grotesk Bold** (headline) + **Inter Regular** (body, if present)

Use for: Brand Mode website sections, project showcase pages, event posters, premium print materials. The Space Mono label sits above the Space Grotesk headline, creating a technical-to-expressive hierarchy.

#### Pairing 6: Minimal Industrial (NEW)

**Space Mono Bold** (headline, all-caps, display size) + whitespace

Use for: single-statement Brand Mode compositions. A poster reading `PRECISION.` in Space Mono Bold, 80px, all-caps, on a charcoal background. No body text. No supporting copy. The monospaced rigidity IS the message.

#### Pairings to AVOID (Updated)

| Combination | Problem |
|---|---|
| Space Mono + JetBrains Mono in the same composition | Two monospaced fonts create visual confusion -- the viewer cannot distinguish their roles |
| Space Mono for body text | Monospaced fonts at body sizes in paragraph form are difficult to read |
| Space Mono in Life Mode contexts | The industrial register clashes with the warm, human tone of Life Mode content |
| Space Grotesk in all-caps | The geometric letterforms lose distinctiveness in uppercase; use Space Mono for all-caps display instead |

---

### Updated Web Specifications

#### Additional Google Fonts Loading

```html
<link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
```

Add this to the existing font loading block. Total font payload increases by approximately 15-20KB.

#### Additional CSS Implementation

```css
:root {
  --font-display-mono: 'Space Mono', 'JetBrains Mono', 'Courier New', monospace;
  /* Existing variables remain unchanged */
}

/* Industrial Display - Space Mono */
.text-industrial-display {
  font-family: var(--font-display-mono);
  font-size: clamp(2.25rem, 5vw, 5rem);
  font-weight: 700;
  line-height: 1.05;
  letter-spacing: 0.05em;
  text-transform: uppercase;
}

/* Section Label - Space Mono */
.text-section-label {
  font-family: var(--font-display-mono);
  font-size: 0.6875rem;
  font-weight: 700;
  line-height: 1.4;
  letter-spacing: 0.15em;
  text-transform: uppercase;
  color: var(--color-medium-gray);
}

/* Technical Caption - Space Mono */
.text-technical-caption {
  font-family: var(--font-display-mono);
  font-size: 0.625rem;
  font-weight: 400;
  line-height: 1.4;
  letter-spacing: 0.10em;
  text-transform: uppercase;
  color: var(--color-medium-gray);
}

/* Brand Mode section label + heading pattern */
.brand-section .text-section-label {
  margin-bottom: 0.75rem;
  color: var(--color-electric-blue);
}

.brand-section h2 {
  font-family: var(--font-heading);
  font-size: clamp(2rem, 4vw, 3rem);
  font-weight: 700;
  letter-spacing: -0.02em;
}

/* Industrial display on dark backgrounds */
.on-dark .text-section-label {
  color: var(--color-signal-blue, var(--color-electric-blue));
}

.on-dark .text-technical-caption {
  color: var(--color-medium-gray);
}
```

---

### Updated Performance Notes

- Adding Space Mono increases font payload by approximately 15-20KB (two weights: 400 and 700)
- Total font payload target updated: under 170KB for all four families
- Space Mono should be loaded with `font-display: swap` and only on pages that use the industrial register
- For pages that do not use Brand Mode styling (parent portal, blog), Space Mono can be omitted from the font load to save bandwidth
- Consider subsetting Space Mono to uppercase Latin characters only (since it is predominantly used in all-caps contexts) to reduce file size by approximately 40%

---

### Updated Type System Summary

| Typeface | Role | Register | Sizes | Transform |
|---|---|---|---|---|
| Space Grotesk | Headlines, display | Both (primary heading font) | 20-140px | Sentence case (never all-caps) |
| Inter | Body, UI, captions | Both (workhorse font) | 12-18px | Sentence case (all-caps for overlines and buttons only) |
| JetBrains Mono | Code, technical data | Both (functional mono) | 12-16px | As written (code is case-sensitive) |
| Space Mono | Industrial display, labels | Brand Mode only | 10-14px (labels) or 36-80px (display) | UPPERCASE (always all-caps) |

---

*Document version: 2.0*
*Updated: 2026-02-22*
*Inspiration sources: BlankedStudios, Teenage Engineering*
