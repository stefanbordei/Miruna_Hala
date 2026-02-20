# Phase 1: Scaffolding - Research

**Researched:** 2026-02-20
**Domain:** React + Vite + Tailwind v4 project initialization, TypeScript contracts, static asset wiring
**Confidence:** HIGH

---

## Summary

Phase 1 creates the runnable skeleton: a Vite 7 dev server on port 20000, the full stack installed and wired, all 9 cast images imported via static `src/assets/` imports, and TypeScript type contracts defined for the game domain. No CONTEXT.md exists, so research covers the full stack per the additional context and prior decisions.

The stack is well-established and the tooling is current-generation: Vite 7 scaffolds the project in seconds, Tailwind v4 requires only the `@tailwindcss/vite` plugin with no config file, Zustand v5 uses a slightly different TypeScript syntax (`create<T>()()`), and framer-motion v12 continues to be installable under the `framer-motion` package name though imports can also use `motion/react` from the new `motion` package. The primary wrinkle is that the project lives on the Desktop (`/Users/stefan/Desktop/`) and source images have filenames with spaces and mixed casing — these must be copied to `src/assets/` with safe, normalized names before importing.

**Primary recommendation:** Scaffold with `npm create vite@latest` using `react-ts` template, add all stack packages in one `npm install`, copy and normalize image assets into `src/assets/`, add the Tailwind v4 Vite plugin, lock the dev server to port 20000 with `strictPort: true`, and define all TypeScript domain types in `src/types/game.ts` before writing a single component.

---

<phase_requirements>
## Phase Requirements

| ID | Description | Research Support |
|----|-------------|-----------------|
| INFRA-01 | Served on localhost:20000 | Vite `server.port: 20000, strictPort: true` in `vite.config.ts` — verified from official Vite docs |
| INFRA-02 | React + Vite + Tailwind CSS + Framer Motion + Zustand stack | All packages verified on npm; exact install command documented below; Tailwind v4 uses `@tailwindcss/vite` plugin with no config file |
</phase_requirements>

---

## Standard Stack

### Core

| Library | Version (npm latest) | Purpose | Why Standard |
|---------|---------------------|---------|--------------|
| react | 19.2.4 | UI rendering | Current stable; React 19 features (Actions, improved concurrent) relevant later |
| react-dom | 19.2.4 | DOM renderer | Paired with react |
| vite | 7.3.1 | Dev server + bundler | Fastest dev server; HMR; ES module native |
| @vitejs/plugin-react | 5.1.4 | JSX transform, HMR | Official React plugin for Vite; uses Babel/oxc |
| typescript | 5.9.3 | Type safety | Latest stable; isolatedModules required by Vite |
| tailwindcss | 4.2.0 | Utility CSS | v4 — zero-config, no tailwind.config.js needed |
| @tailwindcss/vite | 4.2.0 | Tailwind v4 Vite integration | Replaces PostCSS config entirely |
| framer-motion | 12.34.3 | Animation library | Required by INFRA-02; v12 fully supports React 19 |
| zustand | 5.0.11 | State management | Required by prior decisions; persist middleware built-in |
| howler | 2.2.4 | Audio | Required by prior decisions (replaces Web Audio API) |

### Supporting (dev/types)

| Library | Version | Purpose | When to Use |
|---------|---------|---------|-------------|
| @types/react | 19.2.14 | TypeScript types for React | Always with TS |
| @types/react-dom | 19.x | TypeScript types for ReactDOM | Always with TS |
| @types/howler | 2.2.12 | TypeScript types for howler | Required — howler has no bundled types |

### Alternatives Considered

| Instead of | Could Use | Tradeoff |
|------------|-----------|----------|
| `framer-motion` (npm package) | `motion` (new package, `import from "motion/react"`) | `framer-motion` v12 is still actively published and the same version (12.34.3); both work. Keep `framer-motion` since INFRA-02 names it explicitly and it avoids an import-path change |
| `@vitejs/plugin-react` | `@vitejs/plugin-react-swc` | SWC is faster but less configurable; either works; default template uses plugin-react |

**Installation (single command after scaffold):**

```bash
npm install framer-motion zustand howler
npm install -D tailwindcss @tailwindcss/vite @types/howler
```

---

## Architecture Patterns

### Recommended Project Structure

```
src/
├── assets/           # ALL images imported here (static, hashed in build)
│   ├── cast/         # 9 normalized JPEG/WebP cast photos
│   │   ├── dani-otil.jpg
│   │   ├── dani-popescu.jpeg
│   │   ├── florin-ristei-1.jpg
│   │   ├── florin-ristei-2.jpg
│   │   ├── ramona-olaru-1.jpg
│   │   ├── ramona-olaru-2.jpg
│   │   ├── razvan-dani.jpg
│   │   ├── razvan-daliana-1.jpg
│   │   └── razvan-daliana-2.webp
│   └── card-back.png # Logo superneata
├── components/       # React components (Phase 2+)
├── store/            # Zustand stores (Phase 2+)
├── types/
│   └── game.ts       # ALL domain types defined here in Phase 1
├── App.tsx           # Entry component — renders asset gallery for Phase 1 verification
├── main.tsx          # ReactDOM.createRoot entry point
└── index.css         # @import "tailwindcss" — only line needed
```

### Pattern 1: Tailwind v4 Vite Plugin Setup

**What:** Import `@tailwindcss/vite` as a Vite plugin. Add one CSS import. No config file.
**When to use:** Always with Tailwind v4 + Vite. This replaces all PostCSS config.

```typescript
// vite.config.ts
// Source: https://tailwindcss.com/docs/installation/using-vite
import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'
import tailwindcss from '@tailwindcss/vite'

export default defineConfig({
  plugins: [
    react(),
    tailwindcss(),
  ],
  server: {
    port: 20000,
    strictPort: true,
  },
})
```

```css
/* src/index.css — entire file content */
/* Source: https://tailwindcss.com/docs/installation/using-vite */
@import "tailwindcss";
```

### Pattern 2: Static Asset Imports from src/assets/

**What:** Import images as ES modules. Vite resolves them to hashed URLs in production. TypeScript recognizes them via `vite/client` types.
**When to use:** ALL images in this project — not the `public/` folder.

```typescript
// Source: https://vite.dev/guide/assets
import daniOtilImg from './assets/cast/dani-otil.jpg'
import cardBackImg from './assets/card-back.png'

// Use in JSX:
<img src={daniOtilImg} alt="Dani Otil" />
```

TypeScript recognizes `*.jpg`, `*.jpeg`, `*.webp`, `*.png` imports via the `vite/client` shim. The scaffold generates `src/vite-env.d.ts` with:

```typescript
/// <reference types="vite/client" />
```

This file must exist and must NOT be deleted. It enables `import img from './foo.png'` without TS errors.

### Pattern 3: Zustand v5 TypeScript Store (for reference, used Phase 2+)

**What:** Zustand v5 requires curried `create<T>()()` syntax in TypeScript. Single parentheses break inference.

```typescript
// Source: https://zustand.docs.pmnd.rs/integrations/persisting-store-data
import { create } from 'zustand'
import { persist } from 'zustand/middleware'

interface GameStore {
  phase: GamePhase
  setPhase: (phase: GamePhase) => void
}

export const useGameStore = create<GameStore>()(
  persist(
    (set) => ({
      phase: 'menu',
      setPhase: (phase) => set({ phase }),
    }),
    { name: 'neata-game' }
  )
)
```

### Pattern 4: TypeScript Domain Type Contracts

**What:** All game domain types defined in `src/types/game.ts` before any component code.
**When to use:** Phase 1 success criterion 3 requires these types to exist and compile cleanly.

```typescript
// src/types/game.ts — define ALL of these in Phase 1

// Card state machine
export type CardStatus = 'faceDown' | 'faceUp' | 'matched'

export interface CardState {
  id: string           // unique instance ID (e.g. 'dani-otil-0', 'dani-otil-1')
  castMemberId: string // which cast member (determines which image)
  status: CardStatus
  imageUrl: string     // resolved by static import, passed in at store init
}

// Game lifecycle phases
export type GamePhase =
  | 'menu'        // difficulty selection screen
  | 'dealing'     // staggered card deal animation playing
  | 'playing'     // active gameplay
  | 'checking'    // board locked: comparing two flipped cards
  | 'victory'     // all pairs matched

// Difficulty configuration
export type DifficultyLevel = 'easy' | 'medium' | 'hard'

export interface DifficultyConfig {
  level: DifficultyLevel
  rows: number
  cols: number
  pairs: number      // castMembers used = pairs
}

export const DIFFICULTY_CONFIGS: Record<DifficultyLevel, DifficultyConfig> = {
  easy:   { level: 'easy',   rows: 3, cols: 4, pairs: 6 },
  medium: { level: 'medium', rows: 4, cols: 4, pairs: 8 },
  hard:   { level: 'hard',   rows: 3, cols: 6, pairs: 9 },
}

// Score / leaderboard entry
export interface ScoreEntry {
  playerName: string
  moves: number
  timeSeconds: number
  difficulty: DifficultyLevel
  achievedAt: string  // ISO 8601 date string
}
```

### Anti-Patterns to Avoid

- **Putting images in `public/`:** Files there are not processed, not hashed, cannot be type-checked, and break `import` syntax. Use `src/assets/` for all game images.
- **Keeping original filenames with spaces:** `import x from './assets/fata carti/dani otil.jpg'` — spaces in import paths are problematic in some toolchains. Normalize names on copy.
- **Using `tailwind.config.js`:** Tailwind v4 does not use it. Creating one will not break things but signals a misunderstanding and may interfere with v4 auto-detection.
- **Writing `create<T>(...)` without currying:** Zustand v5 TypeScript requires `create<T>()()`. Single-call syntax drops type inference. This is a v5 breaking change from v4.
- **Deleting `vite-env.d.ts`:** The scaffold generates this with `/// <reference types="vite/client" />`. Removing it breaks image imports with TS errors like `Cannot find module './foo.png'`.
- **`server.port` without `strictPort: true`:** Without strictPort, Vite silently moves to the next port if 20000 is busy. The INFRA-01 requirement mandates exactly port 20000.

---

## Don't Hand-Roll

| Problem | Don't Build | Use Instead | Why |
|---------|-------------|-------------|-----|
| Dev server port config | Custom express server | Vite `server.port` | Vite handles HMR, TypeScript, asset pipeline |
| CSS utility system | Custom CSS | Tailwind v4 with Vite plugin | Zero-config content detection, JIT |
| Image URL hashing / optimization | Manual copy scripts | Vite `src/assets/` static imports | Auto-hashing, inlining for small assets, tree-shaking |
| State persistence | localStorage wrapper | Zustand `persist` middleware | Handles serialization, hydration, corruption edge cases |
| Animation orchestration | CSS keyframes | Framer Motion | Layout animations, staggered children, gesture integration |
| Audio playback | Web Audio API | howler 2.2.4 | Cross-browser codec handling, AudioContext lifecycle, mute |

**Key insight:** Every "infrastructure" problem in this phase is solved by the chosen stack. No custom tooling is needed at scaffolding stage.

---

## Common Pitfalls

### Pitfall 1: Image Filenames With Spaces

**What goes wrong:** Source images in `/neata_cards/fata carti/` have filenames with spaces (e.g., `dani otil.jpg`, `ramona olaru.jpg`). Importing these directly breaks some shell scripts and can confuse IDEs.

**Why it happens:** The source assets were named naturally, not for code consumption.

**How to avoid:** Copy all 9 images to `src/assets/cast/` with normalized, kebab-case names during scaffolding. Use a copy script or manual rename. Map original filenames to normalized names in the plan.

**Warning signs:** ESLint import errors, IDE can't resolve import, inconsistent behavior between OS.

**Image name mapping (source → normalized):**
```
"dani otil.jpg"                                                           → dani-otil.jpg
"dani.jpeg"                                                               → dani-popescu.jpeg
"florin-ristei-8.jpg"                                                     → florin-ristei-1.jpg
"flrin ristei.jpg"                                                        → florin-ristei-2.jpg
"ramona olaru.jpg"                                                        → ramona-olaru-1.jpg
"ramona-olaru-in-platoul-neatza-cu-razvan-si-dani-1.jpg"                  → ramona-olaru-2.jpg
"razvan-si-dani-la-neatza.jpg"                                            → razvan-dani.jpg
"Razvan-Simion-Daliana-Raducan-2.jpg"                                     → razvan-daliana-1.jpg
"razvan-simion-primele-detalii-despre-nunta-sa-cu-daliana-raducan-2.webp" → razvan-daliana-2.webp
card back: "logo superneata.png"                                          → card-back.png
```

### Pitfall 2: Tailwind v4 Plugin Order in vite.config.ts

**What goes wrong:** Tailwind CSS styles do not apply, or content detection misses class names.

**Why it happens:** If `tailwindcss()` plugin is not listed in `plugins` array, or placed after framework-specific plugins in a conflicting way.

**How to avoid:** Add `tailwindcss()` to `plugins` in `vite.config.ts`. The documented order is: `[react(), tailwindcss()]`. Add `@import "tailwindcss"` to `src/index.css` — ensure `main.tsx` imports `index.css`.

**Warning signs:** No Tailwind styles applied in browser; browser console shows CSS loaded but classes have no effect.

### Pitfall 3: `strictPort` Missing Causes Silent Port Mismatch

**What goes wrong:** `npm run dev` outputs `localhost:20001` silently because 20000 is in use. INFRA-01 fails.

**Why it happens:** Vite's default behavior is to find the next available port. Without `strictPort: true`, a port conflict is silently resolved.

**How to avoid:** Always set `server: { port: 20000, strictPort: true }`. This causes Vite to exit with an error if the port is occupied, forcing explicit resolution.

**Warning signs:** `npm run dev` shows a different port than 20000; no error message.

### Pitfall 4: Zustand v5 TypeScript Syntax Regression

**What goes wrong:** TypeScript loses store type inference; store actions show as `any`.

**Why it happens:** Using v4 syntax `create<MyStore>((set) => ...)` instead of v5 `create<MyStore>()((set) => ...)`.

**How to avoid:** Always use curried syntax `create<T>()()` in TypeScript, even for simple stores without middleware. This is a documented v5 breaking change.

**Warning signs:** Store state and actions resolve to `any` in TypeScript; no TS errors but no autocomplete.

### Pitfall 5: vite-env.d.ts Deleted or Overwritten

**What goes wrong:** TypeScript errors on every image import: `Cannot find module './cast/dani-otil.jpg' or its corresponding type declarations`.

**Why it happens:** The scaffold generates `src/vite-env.d.ts` with `/// <reference types="vite/client" />`. If this file is deleted or the reference removed, image imports lose their type shim.

**How to avoid:** Leave `vite-env.d.ts` exactly as scaffolded. Do not add it to `.gitignore`. Do not recreate it manually without the triple-slash reference.

---

## Code Examples

Verified patterns from official sources:

### Complete vite.config.ts for This Project

```typescript
// Source: https://vite.dev/config/server-options + https://tailwindcss.com/docs/installation/using-vite
import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'
import tailwindcss from '@tailwindcss/vite'

export default defineConfig({
  plugins: [
    react(),
    tailwindcss(),
  ],
  server: {
    port: 20000,
    strictPort: true,
  },
})
```

### Static Image Import Pattern

```typescript
// Source: https://vite.dev/guide/assets
// In a component or assets index file:
import daniOtilImg from '../assets/cast/dani-otil.jpg'
import daniPopescuImg from '../assets/cast/dani-popescu.jpeg'
import florinRistei1Img from '../assets/cast/florin-ristei-1.jpg'
import florinRistei2Img from '../assets/cast/florin-ristei-2.jpg'
import ramonaOlaru1Img from '../assets/cast/ramona-olaru-1.jpg'
import ramonaOlaru2Img from '../assets/cast/ramona-olaru-2.jpg'
import razvanDaniImg from '../assets/cast/razvan-dani.jpg'
import razvanDaliana1Img from '../assets/cast/razvan-daliana-1.jpg'
import razvanDaliana2Img from '../assets/cast/razvan-daliana-2.webp'
import cardBackImg from '../assets/card-back.png'

// Typed as: string (resolved URL at dev time, hashed URL in build)
```

### Assets Index File Pattern

```typescript
// src/assets/index.ts — centralizes all asset imports
export { default as daniOtilImg } from './cast/dani-otil.jpg'
export { default as daniPopescuImg } from './cast/dani-popescu.jpeg'
// ... etc
export { default as cardBackImg } from './card-back.png'

// Usage elsewhere:
import { daniOtilImg, cardBackImg } from '../assets'
```

### Tailwind v4 CSS Entry

```css
/* src/index.css — complete file */
/* Source: https://tailwindcss.com/docs/installation/using-vite */
@import "tailwindcss";
```

### main.tsx Entry Point Pattern

```tsx
// src/main.tsx
import { StrictMode } from 'react'
import { createRoot } from 'react-dom/client'
import './index.css'
import App from './App.tsx'

createRoot(document.getElementById('root')!).render(
  <StrictMode>
    <App />
  </StrictMode>,
)
```

### App.tsx for Phase 1 Verification (All Assets on Screen)

```tsx
// src/App.tsx — temporary Phase 1 verification component
// Shows all images to satisfy success criterion 2
import {
  daniOtilImg, daniPopescuImg, florinRistei1Img, florinRistei2Img,
  ramonaOlaru1Img, ramonaOlaru2Img, razvanDaniImg,
  razvanDaliana1Img, razvanDaliana2Img, cardBackImg
} from './assets'

const castImages = [
  { src: daniOtilImg, alt: 'Dani Otil' },
  { src: daniPopescuImg, alt: 'Dani Popescu' },
  { src: florinRistei1Img, alt: 'Florin Ristei 1' },
  { src: florinRistei2Img, alt: 'Florin Ristei 2' },
  { src: ramonaOlaru1Img, alt: 'Ramona Olaru 1' },
  { src: ramonaOlaru2Img, alt: 'Ramona Olaru 2' },
  { src: razvanDaniImg, alt: 'Razvan si Dani' },
  { src: razvanDaliana1Img, alt: 'Razvan Daliana 1' },
  { src: razvanDaliana2Img, alt: 'Razvan Daliana 2' },
]

export default function App() {
  return (
    <div className="p-4">
      <h1 className="text-2xl font-bold mb-4">Super Neatza Memory Match — Phase 1 Scaffold</h1>
      <div className="mb-4">
        <h2 className="font-semibold">Card Back:</h2>
        <img src={cardBackImg} alt="Card back logo" className="h-32 object-contain" />
      </div>
      <div className="grid grid-cols-3 gap-2">
        {castImages.map(({ src, alt }) => (
          <img key={alt} src={src} alt={alt} className="h-32 w-full object-cover rounded" />
        ))}
      </div>
    </div>
  )
}
```

---

## State of the Art

| Old Approach | Current Approach | When Changed | Impact |
|--------------|------------------|--------------|--------|
| `tailwind.config.js` + PostCSS | `@tailwindcss/vite` plugin + `@import "tailwindcss"` in CSS | Tailwind v4 (Jan 2025) | No config file needed; automatic content detection |
| `@tailwind base; @tailwind components; @tailwind utilities` | `@import "tailwindcss"` | Tailwind v4 | Single import replaces three directives |
| `create<T>()` single call (Zustand v4) | `create<T>()()` curried (Zustand v5) | Zustand v5 (Oct 2024) | Required for TypeScript type inference with middleware |
| `import from "framer-motion"` → Framer-owned | `import from "framer-motion"` OR `import from "motion/react"` | v12 rebranding (2024) | Both work; `framer-motion` package still active at v12.34.3 |
| Vite default port 5173 | Configurable via `server.port` | Always | No change; just configure `port: 20000, strictPort: true` |

**Deprecated/outdated:**
- `tailwind.config.js`: Not used in v4. Do not create it.
- `postcss.config.js` for Tailwind: Not needed with `@tailwindcss/vite` plugin.
- Zustand single-call TypeScript pattern `create<T>(set => ...)`: Broken in v5, use curried form.
- `@tailwind base/components/utilities` CSS directives: Replaced by `@import "tailwindcss"` in v4.

---

## Open Questions

1. **Cast member identity mapping**
   - What we know: 9 images exist; filenames suggest identities (dani, florin, ramona, razvan, daliana) but some are unclear (two Florin Ristei files, two Dani files, three Razvan-related files)
   - What's unclear: Which images represent which specific cast member for the game pairs? Are some duplicates (alternate shots of same person) or different people?
   - Recommendation: Define the `castMemberId` mapping in `src/types/game.ts` or a `src/assets/castMembers.ts` file during Phase 1 to lock this in before Phase 2 game logic.

2. **Image quality / aspect ratio normalization**
   - What we know: Images range from 509x613 to 1440x1440px; mix of JPEG/WebP; some are portrait, some square
   - What's unclear: Will cards use `object-cover` to crop uniformly? Any images need to be replaced before launch?
   - Recommendation: Use `object-cover` with a fixed card face aspect ratio (e.g., 2:3 portrait). No image processing needed in Phase 1 — just get them rendering.

3. **`motion` vs `framer-motion` package strategy**
   - What we know: `framer-motion` at v12.34.3 is the same codebase as the new `motion` package; INFRA-02 names "Framer Motion"
   - What's unclear: Will the project ever need to migrate to `motion/react` imports?
   - Recommendation: Install `framer-motion` and use `import { motion } from "framer-motion"` throughout. This satisfies INFRA-02 literally and avoids unnecessary import path decisions in Phase 1.

---

## Sources

### Primary (HIGH confidence)
- `npm info [package] version` — Verified current versions for all 10 packages directly from npm registry (2026-02-20)
- [https://vite.dev/config/server-options](https://vite.dev/config/server-options) — `server.port` and `server.strictPort` options, types, defaults
- [https://vite.dev/guide/assets](https://vite.dev/guide/assets) — Static asset import patterns, `src/assets/` vs `public/` distinction
- [https://tailwindcss.com/docs/installation/using-vite](https://tailwindcss.com/docs/installation/using-vite) — Tailwind v4 Vite plugin setup, `@import "tailwindcss"` syntax
- [https://vite.dev/guide/features](https://vite.dev/guide/features) — `vite/client` types reference, `vite-env.d.ts` pattern, `isolatedModules` requirement

### Secondary (MEDIUM confidence)
- [https://zustand.docs.pmnd.rs/migrations/migrating-to-v5](https://zustand.docs.pmnd.rs/migrations/migrating-to-v5) — Zustand v5 breaking changes, curried create syntax, persist behavior change (official docs, verified)
- [https://zustand.docs.pmnd.rs/integrations/persisting-store-data](https://zustand.docs.pmnd.rs/integrations/persisting-store-data) — persist middleware TypeScript example (official docs)
- [https://motion.dev/docs/react-upgrade-guide](https://motion.dev/docs/react-upgrade-guide) — framer-motion to motion migration guide (official, but page content partially inaccessible via fetch)
- [https://vite.dev/guide/](https://vite.dev/guide/) — Scaffold command, Node.js requirements, current Vite version 7.3.1

### Tertiary (LOW confidence)
- WebSearch results for ecosystem patterns and community confirmation of findings above

---

## Metadata

**Confidence breakdown:**
- Standard stack: HIGH — all versions verified directly from npm registry 2026-02-20
- Architecture: HIGH — patterns sourced from official Vite and Tailwind docs
- Pitfalls: HIGH — grounded in official docs and directly observed source asset filenames
- TypeScript types: MEDIUM — domain types are custom-designed for this game; structure is sound but `castMemberId` mapping needs human validation

**Research date:** 2026-02-20
**Valid until:** 2026-03-20 (stable libraries; Tailwind and Vite release frequently but config patterns stable)
