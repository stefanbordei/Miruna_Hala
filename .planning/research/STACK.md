# Stack Research

**Domain:** Browser-based memory card game (React SPA)
**Researched:** 2026-02-20
**Confidence:** HIGH — core stack verified via npm registries and official sources; library version numbers confirmed via live web search.

---

## Recommended Stack

### Core Technologies

| Technology | Version | Purpose | Why Recommended |
|------------|---------|---------|-----------------|
| React | ^19.2.4 | UI framework | Current stable major; ships with concurrent features, improved hooks, and server components groundwork. React 19.2 released Oct 2025 — no reason to stay on 18 for a new greenfield game. |
| Vite | ^7.3.1 | Build tool / dev server | The 2025 standard for React SPAs. 31M weekly downloads, sub-50ms HMR, native ESM, `create-vite` scaffolds the whole project in one command. Replaced CRA permanently. |
| TypeScript | ^5.x (bundled with Vite template) | Type safety | Vite's `react-ts` template includes it. Eliminates whole classes of bugs in game state management (card state enums, difficulty types, score records). |
| Tailwind CSS | ^4.2 | Utility-first styling | v4 (Jan 2025) dropped the config file, uses a single `@import "tailwindcss"` in CSS, zero setup friction. 5x faster full builds. Perfect for rapid iteration on playful, colorful UI. |
| Framer Motion (now "Motion") | ^12.34.2 | Animation engine | The de-facto standard for polished React animations. v12 ships a hybrid JS + native browser API engine capable of 120fps GPU-accelerated transforms — ideal for card flip sequences, match celebrations, and entrance animations. Rebranded as `motion` package but `framer-motion` package still maintained and identical. |

### Supporting Libraries

| Library | Version | Purpose | When to Use |
|---------|---------|---------|-------------|
| howler | ^2.2.4 | Sound effects | Wraps Web Audio API + HTML5 Audio fallback. Use for all in-game SFX: card flip, match found, no-match, win fanfare. Works reliably across browsers including iOS Safari (notorious for audio autoplay restrictions). |
| zustand | ^5.0.11 | Global game state | Lightweight, hook-based store with zero boilerplate. Use for game state (cards, flipped indices, matched pairs, timer, difficulty, score) that needs to be shared across components without prop drilling. Integrates cleanly with `localStorage` via middleware. |
| @types/howler | ^2.2.x | TypeScript types for howler | Always pair with `howler` — not included in main package. Install as devDependency. |

### Development Tools

| Tool | Version | Purpose | Notes |
|------|---------|---------|-------|
| @playwright/test | ^1.58.2 | E2E testing | Project requirement. Playwright 1.57+ now uses Chrome for Testing (not Chromium) for both headed/headless — more faithful browser parity. Run `npx playwright install` after `npm install -D @playwright/test`. |
| @tailwindcss/vite | ^4.x | Tailwind v4 Vite plugin | Required for Tailwind v4 integration with Vite. Replaces the PostCSS-based setup from v3. Install alongside `tailwindcss`. |
| eslint | ^9.x | Linting | Vite 7 scaffolds with ESLint 9 flat config (`eslint.config.js`) by default. Use as-is. |
| prettier | ^3.x | Code formatting | Pair with ESLint for consistent style. |
| vite-plugin-react | ^4.x | Babel/SWC React transform | Included in `create-vite` `react-ts` template. Choose SWC variant (`@vitejs/plugin-react-swc`) for faster builds. |

---

## Installation

```bash
# Scaffold project (React + TypeScript + Vite)
npm create vite@latest super-neatza-memory-match -- --template react-ts

cd super-neatza-memory-match

# Core runtime dependencies
npm install framer-motion zustand howler

# Tailwind v4 with Vite plugin
npm install tailwindcss @tailwindcss/vite

# Dev dependencies
npm install -D @types/howler @playwright/test

# Install Playwright browsers
npx playwright install
```

Add to `src/index.css`:
```css
@import "tailwindcss";
```

Add to `vite.config.ts`:
```ts
import tailwindcss from '@tailwindcss/vite'
import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react-swc'

export default defineConfig({
  plugins: [react(), tailwindcss()],
  server: { port: 20000 },
})
```

---

## Alternatives Considered

| Recommended | Alternative | When to Use Alternative |
|-------------|-------------|-------------------------|
| Framer Motion ^12 | React Spring | If you need physics-based spring simulations and don't need layout animations. Framer Motion is more ergonomic for card flip sequences specifically. |
| Tailwind CSS v4 | Tailwind CSS v3 | If your team already has a v3 config they want to preserve. v4 is the standard for new projects in 2025. |
| howler | Native Web Audio API | Only if bundle size is critical and you have a dedicated audio engineer. howler abstracts autoplay policy, codec fallbacks, and mobile quirks — do not re-invent this for a game jam or polished product. |
| howler | Tone.js | Tone.js is for generative/musical audio (synthesizers, sequencers). Howler is for preloaded SFX playback — right tool for card game sounds. |
| zustand | React Context + useReducer | Acceptable for tiny games with no mid-game persistence requirements. Zustand is simpler to test, easier to serialize to localStorage, and scales better when adding features like difficulty presets and global sound toggle. |
| zustand | Redux Toolkit | Redux is justified at enterprise scale or when time-travel debugging is needed. Overkill for a single-screen card game. |
| Playwright | Vitest + Testing Library | Vitest for unit tests of game logic is also recommended as a complement — but Playwright is the project requirement for E2E and cannot be substituted. |
| @vitejs/plugin-react-swc | @vitejs/plugin-react (Babel) | Use the Babel plugin only if you need Babel plugins not yet ported to SWC. SWC is 20x faster on large codebases; for a game this is negligible but there's no reason to prefer Babel. |

---

## What NOT to Use

| Avoid | Why | Use Instead |
|-------|-----|-------------|
| Create React App (CRA) | Deprecated and unmaintained since 2023. Webpack-based, extremely slow dev server, no longer receives security patches. | Vite with `create-vite` |
| Next.js | Server-side rendering machinery adds zero value to a purely client-side browser game. File-based routing is irrelevant. Adds build complexity and overhead. | Plain React + Vite SPA |
| Redux (legacy) / react-redux | 3-5x the boilerplate of Zustand for the same result. Actions, reducers, selectors, store setup — all unnecessary ceremony for game state. | Zustand |
| Anime.js | CSS-in-JS animation library that duplicates what Framer Motion already provides. Two animation systems in one project creates conflicts and bloat. | Framer Motion exclusively |
| jQuery | Explicitly anti-pattern with React. Direct DOM manipulation breaks React's reconciler. | Never in React projects |
| Web Audio API directly (without howler) | Browser autoplay policies, iOS Safari quirks, and codec differences require significant boilerplate. Howler solves all of this. | howler ^2.2.4 |
| Tailwind CSS v3 `tailwind.config.js` setup | v3 content path configuration, PostCSS setup, and JIT quirks are replaced by simpler v4 patterns. Starting a new project on v3 incurs technical debt from day one. | Tailwind CSS v4 |
| `react-spring` for card flips | More verbose API for this use case. `framer-motion` handles `rotateY`, `backfaceVisibility`, and `transformStyle: preserve-3d` with less code. | Framer Motion |

---

## Stack Patterns by Variant

**For the 3 difficulty levels (Easy / Medium / Hard):**
- Store difficulty config as a typed constant map (e.g., `{ easy: { pairs: 6 }, medium: { pairs: 10 }, hard: { pairs: 15 } }`)
- Keep selected difficulty in Zustand store, persist to `localStorage` via `zustand/middleware` `persist` middleware
- Because Zustand's `persist` middleware handles JSON serialization automatically — no manual `JSON.stringify` calls

**For card flip animation (CSS 3D + Framer Motion):**
- Use `motion.div` with `rotateY: 180` variant on flipped state
- Apply `transformStyle: "preserve-3d"` and `backfaceVisibility: "hidden"` to front/back faces via Tailwind's `[style]` escape or inline styles
- Because Framer Motion's layout animation system handles stagger and spring physics, reducing custom CSS

**For local leaderboard (localStorage):**
- Use Zustand `persist` middleware with `localStorage` as storage backend
- Store scores as `Array<{ name: string; time: number; moves: number; difficulty: string; date: string }>`
- Because Zustand persist serializes and rehydrates on mount automatically — zero boilerplate

**For sound effects:**
- Create a single `useSound` hook wrapping a `Howl` instance per SFX asset
- Preload all sounds on first user interaction (click) to satisfy browser autoplay policies
- Because howler's `preload: true` and `html5: false` (Web Audio API mode) gives lowest latency on SFX triggers

---

## Version Compatibility

| Package | Compatible With | Notes |
|---------|-----------------|-------|
| react@^19.2.4 | framer-motion@^12 | Verified — Motion v12 explicitly supports React 19 |
| react@^19.2.4 | zustand@^5.0.11 | Verified — Zustand 5 uses `useSyncExternalStore`, React 18+ API |
| vite@^7.3.1 | @tailwindcss/vite@^4.x | Designed together — official Tailwind v4 Vite plugin |
| vite@^7.3.1 | @vitejs/plugin-react-swc@^3.x | Maintained by Vite team, kept in sync |
| @playwright/test@^1.58.2 | Node.js 20+ | Playwright 1.58 requires Node 18+; Vite 7 requires Node 20.19+ — use Node 20+ for both |

---

## Sources

- https://vite.dev/blog/announcing-vite7 — Vite 7.0 release announcement, version 7.3.1 confirmed on npm (Feb 2026)
- https://react.dev/blog/2025/10/01/react-19-2 — React 19.2 release, current version 19.2.4
- https://tailwindcss.com/blog/tailwindcss-v4 — Tailwind v4.0 release, v4.2 current (Jan 2025)
- https://motion.dev/docs/react — Framer Motion / Motion library official docs, v12.34.2 on npm
- https://www.npmjs.com/package/howler — howler 2.2.4, last published 2 years ago (stable, no breaking changes expected)
- https://www.npmjs.com/package/zustand — zustand 5.0.11, published 18 days ago (Feb 2026)
- https://playwright.dev/docs/release-notes — @playwright/test 1.58.2, published 13 days ago (Feb 2026)
- https://developer.mozilla.org/en-US/docs/Games/Techniques/Audio_for_Web_Games — Web Audio API game audio best practices (MDN)
- https://hookedonui.com/animating-react-uis-in-2025-framer-motion-12-vs-react-spring-10/ — Framer Motion 12 vs React Spring comparison (2025)
- https://makersden.io/blog/react-state-management-in-2025 — React state management landscape 2025 (Zustand recommendation)

---

*Stack research for: Super Neatza Memory Match — browser-based memory card game*
*Researched: 2026-02-20*
